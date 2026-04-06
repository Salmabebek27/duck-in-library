<?php

namespace App\Http\Controllers;

use App\Models\Pinjam;
use App\Models\Buku;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PinjamController extends Controller
{
   public function index(Request $request)
{
    $search = $request->get('search');
    $status = $request->get('status');

    // ADMIN
    if (Auth::user()->role === 'admin') {

        $pinjams = Pinjam::with(['user', 'buku'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('buku', function ($q) use ($search) {
                    $q->where('judul_buku', 'like', "%{$search}%");
                });
            })
            ->when($status && $status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        // 🔥 INI KUNCI AJAX
        if ($request->has('search') || $request->has('status')) {
            return view('pinjams._list', compact('pinjams'))->render();
        }

        return view('pinjams.index', compact('pinjams'));
    }

    // USER (BIAR GAK ERROR)
    $pinjams = Pinjam::where('user_id', Auth::id())
        ->with('buku')
        ->latest()
        ->get();

    return view('pinjams.user_index', compact('pinjams'));
}

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali_estimasi' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // Cek double booking
        $sudahBooking = Pinjam::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['pending', 'pinjam'])
            ->exists();

        if ($sudahBooking) {
            return back()->with('error', 'Kamu sudah membooking/meminjam buku ini!');
        }

        if ($buku->tersedia <= 0) {
            return back()->with('error', 'Maaf, stok buku habis!');
        }

        // Simpan transaksi
        $pinjam = new Pinjam();
        $pinjam->user_id = Auth::id();
        $pinjam->buku_id = $buku->id;
        $pinjam->tanggal_pinjam = $request->tanggal_pinjam;
        $pinjam->tanggal_kembali_estimasi = $request->tanggal_kembali_estimasi;
        $pinjam->status = 'pending';
        $pinjam->save();

        // Notifikasi untuk User
        $this->sendNotification(Auth::id(), 'Booking Berhasil! 🦆', 'Buku ' . $buku->judul_buku . ' berhasil dipesan.');

        // Notifikasi untuk semua Admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $this->sendNotification($admin->id, 'Ada Booking Baru! 🚨', Auth::user()->username . ' pesan buku ' . $buku->judul_buku);
        }

        return redirect()->route('user.katalog')->with('success', 'Booking berhasil!');
    }

    public function approve(Pinjam $pinjam)
    {
        $buku = $pinjam->buku;
        if ($buku->tersedia > 0) {
            $buku->decrement('tersedia');
            $pinjam->update([
                'status' => 'pinjam',
                'tanggal_pinjam' => now()
            ]);
            return back()->with('success', 'Pinjaman disetujui!');
        }
        return back()->with('error', 'Stok buku habis!');
    }

    public function update(Request $request, Pinjam $pinjam)
    {
        if (strtolower($pinjam->status) !== 'pinjam') {
            return back()->with('error', 'Transaksi ini sudah selesai.');
        }

        $tglKembaliReal = now();
        $denda = 0;
        $tarifPerHari = 2000;
        $deadline = Carbon::parse($pinjam->tanggal_kembali_estimasi);

        if ($tglKembaliReal->gt($deadline)) {
            $selisihHari = (int) $tglKembaliReal->diffInDays($deadline);
            $denda = $selisihHari * $tarifPerHari;
        }

        $pinjam->buku->increment('tersedia');

        $pinjam->update([
            'status' => 'kembali',
            'tanggal_kembali_real' => $tglKembaliReal,
            'denda' => $denda
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }

    public function kembalikan(Pinjam $pinjam)
    {
        try {
            DB::transaction(function () use ($pinjam) {
                $pinjam->update([
                    'status' => 'kembali',
                    'tanggal_kembali_real' => now(),
                ]);
                $pinjam->buku->increment('tersedia');
            });
            return redirect()->back()->with('success', 'Buku berhasil dikembalikan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses.');
        }
    }

    public function destroy(Pinjam $pinjam)
    {
        if ($pinjam->status == 'pending') {
            $pinjam->delete();
            return back()->with('success', 'Booking dibatalkan.');
        }
        return back()->with('error', 'Tidak bisa membatalkan.');
    }

    // Fungsi statis untuk Notifikasi di Layout (Mencegah Error 500)
    public static function getNotifikasi()
    {
        if (!Auth::check()) return collect();

        return Pinjam::where('user_id', Auth::id())
            ->where('status', 'pinjam')
            ->get()
            ->map(function ($pinjam) {
                $deadline = Carbon::parse($pinjam->tanggal_kembali_estimasi);
                $hariIni = now()->startOfDay();
                
                if ($hariIni->gt($deadline)) {
                    $selisih = $hariIni->diffInDays($deadline);
                    $pinjam->pesan_peringatan = "Telat $selisih hari! Denda Rp " . number_format($selisih * 2000);
                    $pinjam->tipe_notif = 'bahaya';
                }
                return $pinjam;
            })->filter(fn($p) => isset($p->pesan_peringatan));
    }

    // Helper kirim notif biar kode gak berantakan
    private function sendNotification($userId, $title, $message) {
        $notif = new Notification();
        $notif->user_id = $userId;
        $notif->title = $title;
        $notif->message = $message;
        $notif->save();
    }
}
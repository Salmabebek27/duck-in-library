<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeedbackController extends Controller
{
    /**
     * Tampilan form feedback untuk User
     */
    public function create()
    {
        return view('feedback.user_index');
    }

    /**
     * Proses simpan feedback dari User & Kirim Notif ke Admin
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'pesan' => 'required|string|max:1000'
        ]);
        
        // 2. Simpan ke database tabel feedbacks
        $feedback = Feedback::create([
            'user_id' => auth()->id(),
            'pesan'   => $request->pesan
        ]);

        // 3. FITUR NOTIFIKASI: Cari semua admin untuk diberi tahu
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title'   => 'Kritik & Saran Baru! 🦆',
                'message' => auth()->user()->username . ' mengirim masukan: "' . Str::limit($request->pesan, 50) . '"',
                'is_read' => false
            ]);
        }

        return back()->with('success', 'Terima kasih atas masukannya! Admin sudah kami beri tahu. 🦆');
    }

    /**
     * Dashboard Admin untuk melihat daftar masukan
     */
    public function index()
    {
        // Menggunakan eager loading 'user' supaya tidak berat (N+1 problem)
        $feedbacks = Feedback::with('user')->latest()->get();
        return view('admin.feedback_index', compact('feedbacks'));
    }

    /**
     * Admin menghapus masukan
     */
    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return back()->with('success', 'Masukan telah dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Pinjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Tampilkan daftar buku dengan fitur Pencarian AJAX
     */
    public function index(Request $request)
{
    $search = $request->get('search');

    $bukus = Buku::when($search, function ($query) use ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('judul_buku', 'like', "%{$search}%")
              ->orWhere('nama_penulis', 'like', "%{$search}%")
              ->orWhere('nomor_rak', 'like', "%{$search}%")
              ->orWhere('isbn', 'like', "%{$search}%");
        });
    })->latest()->get();

    // 🔥 FIX SEARCH (untuk AJAX & fetch)
    if ($request->has('search')) {
        return view('bukus._book_list', compact('bukus'))->render();
    }

    // ADMIN
    if (auth()->user()->role === 'admin') {
        return view('bukus.index', compact('bukus'));
    }

    // USER
    return view('bukus.user_index', compact('bukus'));
}

    /**
     * Form tambah buku
     */
    public function create()
    {
        return view('bukus.create');
    }

    /**
     * Simpan buku baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul_buku'    => 'required|string|max:255',
            'isbn'          => 'nullable|string|max:20',
            'kategori'      => 'nullable|string|max:100',
            'penerbit'      => 'nullable|string|max:255',
            'stok'          => 'required|integer|min:0',
            'nama_penulis'  => 'required|string|max:255',
            'tanggal_terbit'=> 'nullable|date',
            'nomor_rak'     => 'required|string|max:50',
            'ringkasan'     => 'nullable|string',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['tersedia'] = $request->stok;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('bukus', $namaFile, 'public');
            $data['image'] = $namaFile;
        }

        Buku::create($data);

        return redirect()->route('bukus.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Detail buku
     */
    public function show(Buku $buku)
    {
        return view('bukus.show', compact('buku'));
    }

    /**
     * Form edit buku
     */
    public function edit(Buku $buku)
    {
        return view('bukus.edit', compact('buku'));
    }

    /**
     * Update buku
     */
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul_buku'     => 'required|string|max:255',
            'nama_penulis'   => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:25',
            'penerbit'       => 'nullable|string|max:255',
            'kategori'       => 'nullable|string',
            'stok'           => 'required|integer|min:0',
            'nomor_rak'      => 'required|string|max:50',
            'tanggal_terbit' => 'nullable|date',
            'ringkasan'      => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        $selisihStok = $request->stok - $buku->stok;
        $data['tersedia'] = $buku->tersedia + $selisihStok;

        if ($data['tersedia'] < 0) {
            return back()->with('error', 'Gagal update! Stok lebih kecil dari jumlah yang dipinjam.');
        }

        if ($request->hasFile('image')) {
            if ($buku->image && Storage::disk('public')->exists('bukus/' . $buku->image)) {
                Storage::disk('public')->delete('bukus/' . $buku->image);
            }

            $file = $request->file('image');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('bukus', $namaFile, 'public');
            $data['image'] = $namaFile;
        }

        $buku->update($data);

        return redirect()->route('bukus.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Hapus buku
     */
    public function destroy(Buku $buku)
    {
        if ($buku->image && Storage::disk('public')->exists('bukus/' . $buku->image)) {
            Storage::disk('public')->delete('bukus/' . $buku->image);
        }

        $buku->delete();

        return redirect()->route('bukus.index')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * 🔍 Search Universal (optional fitur global search)
     */
    public function searchUniversal(Request $request)
    {
        $q = $request->query('q');

        if (!$q) {
            return response()->json(['bukus' => [], 'users' => [], 'pinjams' => []]);
        }

        $bukus = Buku::where('judul_buku', 'like', "%{$q}%")
            ->orWhere('nama_penulis', 'like', "%{$q}%")
            ->orWhere('nomor_rak', 'like', "%{$q}%")
            ->limit(5)
            ->get();

        $users = User::where('role', '!=', 'admin')
            ->where(function ($query) use ($q) {
                $query->where('username', 'like', "%{$q}%")
                      ->orWhere('name', 'like', "%{$q}%")
                      ->orWhere('nomor_anggota', 'like', "%{$q}%");
            })
            ->limit(5)
            ->get();

        $pinjams = Pinjam::with(['user', 'buku'])
            ->whereHas('user', function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%");
            })
            ->orWhereHas('buku', function ($query) use ($q) {
                $query->where('judul_buku', 'like', "%{$q}%");
            })
            ->limit(3)
            ->get();

        return response()->json([
            'bukus' => $bukus,
            'users' => $users,
            'pinjams' => $pinjams
        ]);
    }
    
}
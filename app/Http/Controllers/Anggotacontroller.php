<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pinjam; // Pastikan Model Pinjam di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        // Fitur Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('username', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        $anggotas = $query->latest()->get();

        // Cek jika request dari AJAX
        if ($request->ajax()) {
            return view('anggotas._anggota_list', compact('anggotas'))->render();
        }

        return view('anggotas.index', compact('anggotas'));
    }

    /**
     * Fitur Baru: Ambil Histori Peminjaman User via AJAX
     */
    public function getHistori($user_id)
    {
        $histori = Pinjam::where('user_id', $user_id)
                    ->with('buku')
                    ->latest()
                    ->get();

        return response()->json($histori);
    }

    public function create()
    {
        return view('anggotas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'nomor_anggota' => 'required|string|unique:users,nomor_anggota|max:50',
        ]);

        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'nomor_anggota' => $request->nomor_anggota,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user', 
        ]);

        return redirect()->route('anggotas.index')->with('success', 'Anggota baru berhasil ditambahkan! 🦆');
    }

    public function edit($id)
    {
        $anggota = User::findOrFail($id);
        return view('anggotas.edit', compact('anggota'));
    }

    public function update(Request $request, $id)
{
    $anggota = User::findOrFail($id);

    // 1. Validasi Data
    $request->validate([
        'name'           => 'required|string|max:255',
        'username'       => 'required|string|max:255|unique:users,username,' . $id,
        'email'          => 'required|email|unique:users,email,' . $id,
        'nomor_anggota'  => 'nullable|string|max:50|unique:users,nomor_anggota,' . $id, 
        'password'       => 'nullable|min:6',
    ]);

    // 2. Siapkan Data yang akan diupdate
    $data = [
        'name'           => $request->name,
        'username'       => $request->username,
        'email'          => $request->email,
        'nomor_anggota'  => $request->nomor_anggota, // Simpan ke variabel
    ];

    // 3. Cek jika password diisi
    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    // 4. Eksekusi Update
    $anggota->update($data);

    return redirect()->route('anggotas.index')->with('success', 'Data anggota berhasil diperbarui!');
}

    public function destroy($id)
    {
        $anggota = User::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggotas.index')->with('success', 'Anggota berhasil dihapus!');
    }
}
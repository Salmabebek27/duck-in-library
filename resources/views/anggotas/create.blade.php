@extends('layouts.admin')

@section('title', 'Tambah Anggota - Duck In Library')

@section('content')
<div class="p-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('anggotas.index') }}" class="text-gray-500 hover:text-black transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Tambah Anggota Baru</h2>
    </div>

    <div class="bg-white rounded-[30px] p-10 shadow-sm border border-gray-100 max-w-4xl">
        <form action="{{ route('anggotas.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- Nomor Anggota (TAMBAHAN BARU) --}}
                <div class="space-y-2 md:col-span-2">
                    <label class="font-bold text-gray-700 ml-2">ID / Nomor Anggota</label>
                    <input type="text" name="nomor_anggota" value="{{ old('nomor_anggota') }}" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm font-mono uppercase bg-gray-50"
                           placeholder="Contoh: DUCK-001">
                    @error('nomor_anggota')
                        <p class="text-red-500 text-xs mt-1 ml-4">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Lengkap --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm"
                           placeholder="Nama sesuai identitas...">
                </div>

                {{-- Username --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm"
                           placeholder="Untuk login anggota...">
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm"
                           placeholder="contoh@mail.com">
                </div>

                {{-- Password --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm"
                           placeholder="Minimal 6 karakter...">
                </div>
            </div>

            <div class="mt-10 flex justify-end gap-3">
                <a href="{{ route('anggotas.index') }}" class="px-8 py-3 rounded-full font-bold text-gray-500 hover:bg-gray-100 transition">Batal</a>
                <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black px-10 py-3 rounded-full font-bold shadow-md transition-all">
                    Daftarkan Anggota
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
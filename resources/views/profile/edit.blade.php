@extends('layouts.user')

@section('title', 'Profilku - Duck Library')

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tight">Pengaturan Profil 👤</h1>
        <p class="text-gray-500">Kelola informasi akun dan keamanan kamu di sini.</p>
    </div>

    <div class="max-w-4xl space-y-10">
        
        {{-- Section 1: Update Profil (Nama, Username, Email) --}}
        <div class="p-8 bg-white shadow-sm border border-gray-100 rounded-[30px]">
            <div class="max-w-xl">
                <header class="mb-6">
                    <h2 class="text-lg font-black text-gray-800 uppercase italic">Informasi Profil</h2>
                    <p class="text-sm text-gray-500">Update nama lengkap, username, dan alamat email kamu.</p>
                </header>
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Section 2: Ganti Password --}}
        <div class="p-8 bg-white shadow-sm border border-gray-100 rounded-[30px]">
            <div class="max-w-xl">
                <header class="mb-6">
                    <h2 class="text-lg font-black text-gray-800 uppercase italic">Keamanan Akun</h2>
                    <p class="text-sm text-gray-500">Pastikan akun kamu menggunakan password yang kuat dan unik.</p>
                </header>
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Section 3: Hapus Akun (Danger Zone) --}}
        <div class="p-8 bg-red-50 border border-red-100 rounded-[30px]">
            <div class="max-w-xl">
                <header class="mb-6">
                    <h2 class="text-lg font-black text-red-600 uppercase italic">Danger Zone 🚨</h2>
                    <p class="text-sm text-red-400">Setelah akun dihapus, semua data akan hilang permanen. Hati-hati ya!</p>
                </header>
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</div>
@endsection
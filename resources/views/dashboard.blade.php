@extends('layouts.admin')

@section('title', 'Admin Profile')

@section('content')
<div class="p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tight">
            Pengaturan Admin 👤
        </h1>
        <p class="text-gray-500">
            Kelola informasi akun admin dan keamanan di sini.
        </p>
    </div>

    <div class="max-w-4xl space-y-10">

        <!-- 🔹 SECTION 1: INFO ADMIN -->
        <div class="p-8 bg-white shadow-sm border border-gray-100 rounded-[30px]">
            <div class="max-w-xl space-y-4">

                <header class="mb-6">
                    <h2 class="text-lg font-black text-gray-800 uppercase italic">
                        Informasi Admin
                    </h2>
                    <p class="text-sm text-gray-500">
                        Detail akun admin yang sedang login.
                    </p>
                </header>

                <!-- USER ICON -->
                <div class="flex justify-center mb-4">
                    <i class="fas fa-user-circle text-6xl text-yellow-400"></i>
                </div>

                <!-- DATA -->
                <div>
                    <label class="text-xs text-gray-400 uppercase font-bold">Username</label>
                    <div class="mt-1 p-3 rounded-xl bg-gray-50 text-gray-700 font-medium">
                        {{ Auth::user()->username }}
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-400 uppercase font-bold">Nama Lengkap</label>
                    <div class="mt-1 p-3 rounded-xl bg-gray-50 text-gray-700 font-medium">
                        {{ Auth::user()->name }}
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-400 uppercase font-bold">Email</label>
                    <div class="mt-1 p-3 rounded-xl bg-gray-50 text-gray-700 font-medium">
                        {{ Auth::user()->email }}
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-400 uppercase font-bold">Role</label>
                    <div class="mt-1 p-3 rounded-xl bg-gray-50 text-gray-700 font-medium">
                        {{ Auth::user()->role }}
                    </div>
                </div>

            </div>
        </div>

        <!-- 🔹 SECTION 2: PASSWORD -->
        <div class="p-8 bg-white shadow-sm border border-gray-100 rounded-[30px]">
            <div class="max-w-xl">

                <header class="mb-6">
                    <h2 class="text-lg font-black text-gray-800 uppercase italic">
                        Keamanan Akun
                    </h2>
                    <p class="text-sm text-gray-500">
                        Ganti password untuk menjaga keamanan akun admin.
                    </p>
                </header>

                <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="text-xs text-gray-400 uppercase font-bold">
                            Password Baru
                        </label>
                        <input type="password" name="password"
                               class="w-full mt-1 p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                               placeholder="Masukkan password baru">
                    </div>

                    <div>
                        <label class="text-xs text-gray-400 uppercase font-bold">
                            Konfirmasi Password
                        </label>
                        <input type="password" name="password_confirmation"
                               class="w-full mt-1 p-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-yellow-400"
                               placeholder="Ulangi password baru">
                    </div>

                    <button type="submit"
                            class="mt-4 w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 rounded-full transition">
                        Simpan Password
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>

<!-- 🔔 ALERT -->
@if (session('status') === 'password-updated' || $errors->any())
<script>
window.onload = function() {

    @if (session('status') === 'password-updated')
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Password kamu sudah diperbarui.',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
    @endif

    @if ($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '{{ $errors->first() }}',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
    @endif

};
</script>
@endif

@endsection
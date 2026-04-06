@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('title', 'Pusat Bantuan - Duck In Library')

@section('content')
<div class="p-6 max-w-5xl mx-auto">
    {{-- Header Section --}}
    <div class="text-center mb-12">
        <div class="inline-block p-4 bg-yellow-100 rounded-3xl mb-4">
            <i class="fas fa-question-circle text-4xl text-yellow-500"></i>
        </div>
        <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tight">Ada yang bisa dibantu?</h2>
        <p class="text-gray-500">Panduan singkat penggunaan sistem Duck In Library</p>
    </div>

    {{-- Panduan Sederhana Section --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">
        {{-- Cara Pinjam --}}
        <div class="bg-white p-8 rounded-[35px] shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mb-6">
                <i class="fas fa-book-reader text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-3">Bagaimana cara meminjam buku?</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Pilih buku yang tersedia di menu <span class="font-bold text-gray-700">Katalog</span>, tekan tombol pinjam, dan tunggu admin memberikan persetujuan (Approve) di sistem.
            </p>
        </div>

        {{-- Status Pinjaman --}}
        <div class="bg-white p-8 rounded-[35px] shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="w-12 h-12 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center mb-6">
                <i class="fas fa-info-circle text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-3">Cek Status Peminjaman</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Kamu bisa melihat riwayat dan status buku yang sedang dipinjam pada menu <span class="font-bold text-gray-700">Histori Peminjaman</span> atau klik profil di pojok kanan atas.
            </p>
        </div>
    </div>

    {{-- Contact Section (WhatsApp, Email, IG) --}}
    <div class="bg-gray-900 rounded-[40px] p-10 text-center text-white shadow-2xl relative overflow-hidden">
        {{-- Dekorasi Bebek --}}
        <div class="absolute -top-10 -right-10 opacity-10 rotate-12">
            <i class="fas fa-duck text-[200px]"></i>
        </div>

        <h3 class="text-2xl font-black uppercase mb-2">Masih Bingung?</h3>
        <p class="text-gray-400 mb-10 text-sm">Hubungi pengembang melalui platform di bawah ini:</p>

        <div class="flex flex-wrap justify-center gap-6">
            {{-- WhatsApp --}}
            <a href="https://wa.me/6281392648398" target="_blank" 
               class="group flex items-center gap-3 bg-white/10 hover:bg-green-500 px-6 py-4 rounded-2xl transition-all duration-300 border border-white/5">
                <i class="fab fa-whatsapp text-2xl group-hover:scale-110 transition"></i>
                <span class="font-bold text-sm">WhatsApp</span>
            </a>

            {{-- Instagram --}}
            <a href="https://instagram.com/qzizahsalmaa" target="_blank" 
               class="group flex items-center gap-3 bg-white/10 hover:bg-pink-500 px-6 py-4 rounded-2xl transition-all duration-300 border border-white/5">
                <i class="fab fa-instagram text-2xl group-hover:scale-110 transition"></i>
                <span class="font-bold text-sm">Instagram</span>
            </a>

            {{-- Email --}}
           {{-- Email Support (Direct ke Gmail Web) --}}
<a href="https://mail.google.com/mail/?view=cm&fs=1&to=admin@ducklibrary.com&su=Tanya%20Admin%20Duck%20Library" 
   target="_blank" 
   class="group flex items-center gap-3 bg-white/10 hover:bg-blue-500 px-6 py-4 rounded-2xl transition-all duration-300 border border-white/5">
    <i class="fas fa-envelope text-2xl group-hover:scale-110 transition"></i>
    <span class="font-bold text-sm">Email Support</span>
</a>
        </div>

        <p class="mt-12 text-[10px] text-gray-500 font-bold uppercase tracking-[0.2em]">
            Duck In Library &bull; Version 3.0 &bull; 2026
        </p>
    </div>
</div>

<style>
    /* Tambahan animasi smooth */
    .transition-all {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
@endsection
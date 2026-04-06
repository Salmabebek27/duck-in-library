@extends('layouts.user')

@section('title', 'Kritik & Saran')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="bg-white rounded-[40px] shadow-2xl overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-gray-100">
        
        {{-- SISI KIRI: ILUSTRASI & TEKS --}}
        <div class="md:w-5/12 bg-black p-12 text-white flex flex-col justify-center items-center text-center">
            <div class="bg-yellow-400 p-6 rounded-[30px] mb-6 animate-bounce-short">
                <i class="fas fa-duck text-black text-6xl">🦆</i> 
                {{-- Kalau icon duck gak muncul, ganti jadi <i class="fas fa-comment-dots text-black text-5xl"></i> --}}
            </div>
            <h2 class="text-3xl font-black uppercase italic leading-tight mb-4">
                Bantu <span class="text-yellow-400">Duck Library</span> Jadi Lebih Kece!
            </h2>
            <p class="text-gray-400 text-sm leading-relaxed italic">
                "Kritik lo adalah vitamin buat sistem kami. Saran lo adalah peta buat masa depan kami. Jangan ragu buat curhat di sini!"
            </p>
            <div class="mt-8 flex gap-2">
                <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
                <span class="w-8 h-2 bg-yellow-400 rounded-full"></span>
                <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
            </div>
        </div>

        {{-- SISI KANAN: FORM --}}
        <div class="md:w-7/12 p-12 bg-white">
            <div class="mb-8">
                <h3 class="text-2xl font-black text-gray-800 uppercase tracking-tighter">Kirim Masukan</h3>
                <p class="text-gray-500 text-sm">Masukan lo bakal langsung dibaca sama Admin.</p>
            </div>

            <form action="{{ route('feedback.store') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Pesan / Saran Anda</label>
                    <textarea name="pesan" rows="6" required
                        class="w-full bg-gray-50 border-2 border-gray-100 rounded-[25px] p-5 text-gray-800 focus:border-yellow-400 focus:ring-0 outline-none transition-all resize-none placeholder:italic"
                        placeholder="Misal: Min, tambahin buku komik dong... atau Sistemnya kurang cepet nih..."></textarea>
                </div>

                <button type="submit" 
                    class="w-full bg-black text-white font-black py-4 rounded-full hover:bg-yellow-400 hover:text-black hover:scale-[1.02] active:scale-95 transition-all duration-300 uppercase tracking-widest text-sm shadow-xl">
                    Kirim Sekarang <i class="fas fa-paper-plane ml-2"></i>
                </button>
            </form>

            
        </div>

    </div>
</div>
@endsection
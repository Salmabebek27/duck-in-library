@extends('layouts.admin')

@section('title', 'Masukan User')

@section('content')
<div class="bg-white rounded-[40px] shadow-2xl p-10 border border-gray-100 min-h-[80vh]">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h1 class="text-4xl font-black text-gray-900 uppercase italic leading-none">
                Suara <span class="text-yellow-400 underline decoration-black decoration-4 underline-offset-4">User</span> 🦆
            </h1>
            <p class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.2em] mt-2 italic">
                Kumpulan Kritik, Saran, dan Curhatan penghuni Duck Library
            </p>
        </div>
        <div class="bg-black text-white px-6 py-2 rounded-full text-[10px] font-black uppercase tracking-widest italic shadow-lg shadow-black/20">
            Total: {{ $feedbacks->count() }} Pesan
        </div>
    </div>

    {{-- Feedback List --}}
    <div class="grid gap-6">
        @forelse($feedbacks as $item)
        <div class="group p-8 bg-gray-50 rounded-[30px] border-l-[12px] border-yellow-400 flex flex-col md:flex-row justify-between items-center gap-6 hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-gray-100">
            
            <div class="flex items-start gap-5 w-full">
                {{-- Avatar Bulat --}}
                <div class="w-14 h-14 rounded-2xl bg-black flex items-center justify-center text-yellow-400 font-black text-xl shadow-lg shrink-0">
                    {{ strtoupper(substr($item->user->username ?? 'G', 0, 1)) }}
                </div>

                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="font-black text-sm text-black uppercase tracking-tight">
                            {{ $item->user->username ?? 'User Tidak Dikenal' }}
                        </h3>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-[9px] font-black uppercase rounded-full tracking-tighter">
                            {{ $item->user->role ?? 'Anggota' }}
                        </span>
                        <span class="text-[10px] text-gray-400 font-bold italic lowercase">
                             • {{ $item->created_at->diffForHumans() }}
                        </span>
                    </div>
                    
                    <div class="relative">
                        <i class="fas fa-quote-left text-yellow-200 absolute -left-4 -top-2 text-2xl -z-0"></i>
                        <p class="text-gray-700 leading-relaxed font-medium italic relative z-10 text-lg">
                            "{{ $item->pesan }}"
                        </p>
                    </div>
                </div>
            </div>

            {{-- Action Button --}}
            <div class="shrink-0 flex items-center gap-2">
                <form action="{{ route('admin.feedback.destroy', $item->id) }}" method="POST" 
                      onsubmit="return confirm('Yakin mau hapus pesan dari {{ $item->user->username }}?')">
                    @csrf 
                    @method('DELETE')
                    <button class="bg-red-50 text-red-400 hover:bg-red-500 hover:text-white w-12 h-12 rounded-2xl flex items-center justify-center transition-all duration-300 shadow-sm hover:shadow-red-200 group-hover:scale-110">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="flex flex-col items-center justify-center py-32 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-comment-slash text-4xl text-gray-300"></i>
            </div>
            <h3 class="text-gray-400 font-black uppercase text-xs tracking-[0.3em] italic">Belum ada masukan yang mampir nih... 🦆</h3>
        </div>
        @endforelse
    </div>
</div>

<style>
    @keyframes bounce-short {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    .animate-bounce-short {
        animation: bounce-short 2s infinite;
    }
</style>
@endsection
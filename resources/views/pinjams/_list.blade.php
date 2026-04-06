@forelse($pinjams as $pinjam)
<tr class="border-b border-gray-50 last:border-0 hover:bg-gray-50/50 transition">
    <td class="p-5">
        <div class="font-black text-gray-800 uppercase text-sm">{{ $pinjam->user->name }}</div>
        <div class="text-[10px] text-gray-400 font-mono tracking-tighter uppercase">
            ID: {{ $pinjam->user->nomor_anggota ?? '#USR-'.$pinjam->user_id }}
        </div>
    </td>

    <td class="p-5">
        <div class="text-gray-700 font-bold text-sm">{{ $pinjam->buku->judul_buku }}</div>
        <div class="flex items-center gap-2 mt-1">
            <span class="text-[9px] uppercase bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded font-black">
                Rak: {{ $pinjam->buku->nomor_rak }}
            </span>
        </div>
    </td>

    <td class="p-5 text-gray-600 text-xs font-bold">
        <i class="far fa-calendar-alt mr-1 text-gray-300"></i>
        {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
    </td>

    <td class="p-5">
        @if($pinjam->status == 'pending')
            <span class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-tight border border-blue-100">
                ⏳ Menunggu
            </span>
        @elseif($pinjam->status == 'pinjam')
            <span class="bg-orange-50 text-orange-600 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-tight border border-orange-100">
                📖 Dipinjam
            </span>
        @elseif($pinjam->status == 'kembali')
            <span class="bg-green-50 text-green-600 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-tight border border-green-100">
                ✅ Selesai
            </span>
        @endif
    </td>

    <td class="p-5">
        <div class="flex justify-center gap-2">
            @if($pinjam->status == 'pending')
                <form action="{{ route('pinjams.approve', $pinjam->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-black text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-800 transition shadow-md shadow-gray-200">
                        Setujui
                    </button>
                </form>
            @endif

            @if($pinjam->status == 'pinjam')
                <form action="{{ route('pinjams.kembalikan', $pinjam->id) }}" method="POST" onsubmit="return confirm('Konfirmasi: Buku telah diterima kembali dan stok akan bertambah?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-green-600 transition shadow-md shadow-green-100">
                        <i class="fas fa-undo mr-1"></i> Terima Kembali
                    </button>
                </form>
            @endif

            @if($pinjam->status == 'kembali')
                <span class="text-gray-300 text-[10px] font-black uppercase italic tracking-widest">Archived</span>
            @endif
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="p-20 text-center">
        <div class="flex flex-col items-center opacity-20">
            <i class="fas fa-folder-open text-5xl mb-3"></i>
            <p class="font-black uppercase tracking-widest text-xs">Data Transaksi Kosong</p>
        </div>
    </td>
</tr>
@endforelse
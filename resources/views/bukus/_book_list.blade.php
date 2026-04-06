@forelse($bukus as $buku)
    <div class="flex flex-col md:flex-row gap-8 py-10 border-b-2 border-gray-100 first:pt-0 last:border-0 last:pb-0 group">
        
        {{-- Cover Buku --}}
        <div class="w-full md:w-52 shrink-0 text-center">
            <div class="relative overflow-hidden rounded-xl shadow-md border border-gray-200">
                <img src="{{ $buku->image ? asset('storage/bukus/' . $buku->image) : 'https://via.placeholder.com/150x200' }}" 
                     alt="Cover Buku" 
                     class="w-full h-72 object-cover group-hover:scale-110 transition duration-500">
            </div>
            <p class="text-[10px] text-gray-400 mt-2 italic font-mono uppercase tracking-tighter">ISBN: {{ $buku->isbn ?? 'Belum Ada' }}</p>
        </div>

        {{-- Detail Buku --}}
        <div class="flex-1 space-y-2 text-gray-800">
            <div class="grid grid-cols-[160px_20px_1fr] items-start text-base gap-y-1">
                <span class="font-bold">Judul Buku</span> <span>=</span> <span class="uppercase font-bold text-yellow-600">{{ $buku->judul_buku }}</span>
                <span class="font-bold">Penulis</span> <span>=</span> <span>{{ $buku->nama_penulis }}</span>
                <span class="font-bold">Penerbit</span> <span>=</span> <span>{{ $buku->penerbit ?? '-' }}</span>
                <span class="font-bold">Kategori</span> <span>=</span> <span class="badge bg-blue-50 text-blue-600 px-2 py-0.5 rounded text-xs font-black inline-block w-fit">{{ $buku->kategori ?? 'Umum' }}</span>
                <span class="font-bold">Tanggal Terbit</span> <span>=</span> <span>{{ $buku->tanggal_terbit ? \Carbon\Carbon::parse($buku->tanggal_terbit)->format('d M Y') : '-' }}</span>
                <span class="font-bold">Penempatan Rak</span> <span>=</span> <span class="font-mono text-blue-500 font-bold">{{ $buku->nomor_rak }}</span>
                <span class="font-bold">Total Stok</span> <span>=</span> <span>{{ $buku->stok }} Buku</span>
            </div>
            
            <div class="mt-4">
                <p class="font-bold text-gray-800">Ringkasan <span class="ml-[73px] inline-block">=</span></p>
                <p class="text-gray-600 leading-relaxed text-justify mt-1 line-clamp-3 break-all md:wrap-break-word text-sm italic">
                    "{{ $buku->ringkasan ?? 'Tidak ada ringkasan untuk buku ini.' }}"
                </p>
                @if(strlen($buku->ringkasan ?? '') > 150)
                    <a href="{{ route('bukus.show', $buku->id) }}" class="text-blue-500 text-xs font-black hover:underline tracking-tight uppercase mt-1 inline-block">Selengkapnya</a>
                @endif
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex flex-col gap-3 min-w-40">
            @if($buku->tersedia > 0)
                <div class="bg-[#4DFF4D] text-black py-2.5 px-5 rounded-full font-black flex items-center justify-between shadow-sm text-[11px] border-2 border-green-500 uppercase tracking-tighter">
                    Ada: {{ $buku->tersedia }} <i class="fas fa-check-circle text-green-700"></i>
                </div>
            @else
                <div class="bg-red-100 text-red-600 py-2.5 px-5 rounded-full font-black flex items-center justify-between shadow-sm text-[11px] border-2 border-red-500 uppercase tracking-tighter">
                    Kosong <i class="fas fa-times-circle text-red-700"></i>
                </div>
            @endif

            <a href="{{ route('bukus.edit', $buku->id) }}" class="bg-[#FDE68A] hover:bg-yellow-400 text-black py-2.5 rounded-full font-black transition shadow-sm text-center text-[11px] flex items-center justify-center gap-2 uppercase tracking-tighter">
                <i class="fas fa-tools"></i> Kelola
            </a>

            <form action="{{ route('bukus.destroy', $buku->id) }}" method="POST" class="w-full" onsubmit="return confirm('Yakin mau hapus buku ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-[#FF0000] hover:bg-red-700 text-white py-2.5 rounded-full font-black transition shadow-sm text-[11px] flex items-center justify-center gap-2 uppercase tracking-tighter">
                    <i class="fas fa-trash-alt"></i> Hapus Buku
                </button>
            </form>
        </div>
    </div>
@empty
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <div class="bg-gray-100 p-8 rounded-full mb-6">
            <i class="fas fa-book-open text-6xl text-gray-200"></i>
        </div>
        <h3 class="text-xl font-black text-gray-300 uppercase tracking-widest italic">Wah, Buku tidak ditemukan! 🦆</h3>
        <p class="text-gray-400 mt-2 font-bold italic">Coba kata kunci lain atau tambah koleksi baru.</p>
    </div>
@endforelse
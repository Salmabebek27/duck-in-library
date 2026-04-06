@extends('layouts.user')

@section('title', 'Katalog Buku - Duck Library')

@section('content')
<div class="p-6">
    {{-- Header Katalog --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tight">Katalog Buku 🦆</h1>
            <p class="text-gray-500 text-sm">Temukan bacaan favoritmu di Duck Library.</p>
        </div>
        
        {{-- Search Bar --}}
        <div class="relative w-full md:w-72">
            <input type="text" id="userSearch" placeholder="Cari judul atau penulis..." 
                class="w-full pl-10 pr-4 py-3 rounded-2xl border-2 border-gray-100 focus:border-yellow-400 focus:outline-none text-sm transition-all shadow-sm">
            <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
        </div>
    </div>

    {{-- Grid Buku --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8" id="katalog-container">
        @forelse($bukus as $buku)
        <div class="bg-white rounded-[35px] p-5 shadow-sm border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all group">
            
            {{-- Area Gambar Sampul (Sekarang bisa diklik ke Detail) --}}
            <a href="{{ route('bukus.show', $buku->id) }}" class="block relative mb-5 overflow-hidden rounded-[25px] h-64 bg-gray-50 items-center justify-center shadow-inner">
                @if($buku->image)
                    <img src="{{ asset('storage/bukus/' . $buku->image) }}" alt="{{ $buku->judul_buku }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                @else
                    <div class="flex flex-col items-center text-gray-300">
                        <i class="fas fa-book text-5xl mb-2"></i>
                        <span class="text-[10px] font-bold uppercase italic">No Cover</span>
                    </div>
                @endif

                {{-- Status Badge --}}
                <div class="absolute top-4 right-4">
                    <span class="{{ $buku->tersedia > 0 ? 'bg-green-500' : 'bg-red-500' }} text-white text-[9px] font-black px-3 py-1.5 rounded-xl uppercase tracking-tighter shadow-lg">
                        {{ $buku->tersedia > 0 ? 'Tersedia' : 'Habis' }}
                    </span>
                </div>
            </a>

            {{-- Detail Buku --}}
            <div class="px-2">
                <a href="{{ route('bukus.show', $buku->id) }}" class="block text-center hover:text-yellow-600 transition-colors">
                    <h3 class="font-black text-gray-800 truncate uppercase text-sm mb-1">{{ $buku->judul_buku }}</h3>
                    <p class="text-[10px] text-gray-400 mb-5 uppercase font-bold tracking-widest italic">{{ $buku->nama_penulis ?? $buku->penulis }}</p>
                </a>
                
                <div class="flex items-center justify-between mb-6 bg-gray-50 p-3 rounded-2xl">
                    <div class="text-left">
                        <p class="text-[8px] text-gray-400 uppercase font-black tracking-tighter">Lokasi Rak</p>
                        <p class="text-xs font-black text-yellow-600">{{ $buku->nomor_rak }}</p>
                    </div>
                    <div class="h-6 w-px bg-gray-200"></div>
                    <div class="text-right">
                        <p class="text-[8px] text-gray-400 uppercase font-black tracking-tighter">Sisa Stok</p>
                        <p class="text-xs font-black text-gray-700">{{ $buku->tersedia }} Unit</p>
                    </div>
                </div>

                {{-- Tombol Booking --}}
                @if($buku->tersedia > 0)
                    <button type="button" 
                            onclick="openBookingModal('{{ $buku->id }}', '{{ $buku->judul_buku }}')"
                            class="w-full bg-gray-800 hover:bg-black text-white font-black py-3.5 rounded-2xl transition-all text-[11px] uppercase tracking-widest flex items-center justify-center gap-2 shadow-lg shadow-gray-100">
                        <i class="fas fa-bookmark text-yellow-400"></i> Booking Buku
                    </button>
                @else
                    <button disabled class="w-full bg-gray-100 text-gray-400 font-black py-3.5 rounded-2xl cursor-not-allowed text-[11px] uppercase tracking-widest">
                        Stok Kosong
                    </button>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full py-32 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-book-open text-3xl text-gray-200"></i>
            </div>
            <p class="text-gray-400 font-bold italic uppercase tracking-widest text-sm">Belum ada koleksi buku.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- Script SweetAlert2 --}}
<script>
function openBookingModal(bukuId, judul) {
    Swal.fire({
        title: '<span class="text-lg font-black uppercase tracking-tight">Pengajuan Booking</span>',
        html: `
            <div class="text-left px-2">
                <p class="text-sm text-gray-500 mb-6">Anda akan meminjam: <br><b class="text-gray-800 uppercase">${judul}</b></p>
                <div class="space-y-4">
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal Pinjam</label>
                        <input type="date" id="tgl_pinjam" class="swal2-input !m-0 !mt-1 !w-full !rounded-xl !text-sm" value="{{ date('Y-m-d') }}">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Estimasi Pengembalian</label>
                        <input type="date" id="tgl_kembali" class="swal2-input !m-0 !mt-1 !w-full !rounded-xl !text-sm">
                    </div>
                    <div class="bg-red-50 p-3 rounded-xl border border-red-100">
                        <p class="text-[10px] text-red-500 font-bold leading-tight">
                            ⚠️ PERHATIAN: Keterlambatan dikenakan denda Rp 2.000/hari dihitung setelah tanggal estimasi.
                        </p>
                    </div>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'AJUKAN SEKARANG',
        cancelButtonText: 'BATAL',
        confirmButtonColor: '#1f2937', // Gray-800
        cancelButtonColor: '#f3f4f6',
        customClass: {
            confirmButton: 'rounded-xl font-black text-xs px-6 py-3',
            cancelButton: 'rounded-xl font-black text-xs px-6 py-3 text-gray-500'
        },
        preConfirm: () => {
            const tglPinjam = document.getElementById('tgl_pinjam').value;
            const tglKembali = document.getElementById('tgl_kembali').value;
            
            if (!tglPinjam || !tglKembali) {
                Swal.showValidationMessage('Harap lengkapi tanggal!');
            }
            if (new Date(tglKembali) <= new Date(tglPinjam)) {
                Swal.showValidationMessage('Tanggal kembali tidak valid!');
            }
            
            return { tglPinjam, tglKembali };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('pinjams.store') }}";
            
            const fields = {
                '_token': "{{ csrf_token() }}",
                'buku_id': bukuId,
                'tanggal_pinjam': result.value.tglPinjam,
                'tanggal_kembali_estimasi': result.value.tglKembali
            };

            for (const key in fields) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            }
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Fitur Search Sederhana
document.getElementById('userSearch').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll('#katalog-container > div');
    
    cards.forEach(card => {
        let title = card.querySelector('h3').innerText.toLowerCase();
        let author = card.querySelector('p').innerText.toLowerCase();
        if (title.includes(value) || author.includes(value)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});
</script>
@endsection
@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('title', 'Detail Buku - ' . $buku->judul_buku)

@section('content')
<div class="p-6 flex justify-center">
    <div class="w-full max-w-6xl">
        
        {{-- Tombol Back & Header --}}
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ auth()->user()->role === 'admin' ? route('bukus.index') : route('user.katalog') }}" 
               class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-sm text-gray-500 hover:text-black hover:shadow-md transition-all">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight">Detail Informasi Buku 📖</h2>
                <p class="text-sm text-gray-400">Lihat spesifikasi lengkap dan ketersediaan koleksi.</p>
            </div>
        </div>

        {{-- Card Utama --}}
        <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 flex flex-col md:flex-row gap-8 md:gap-16 p-8 md:p-12 relative overflow-hidden">
            
            {{-- Status Badge Modern (Top Right) --}}
            <div class="absolute top-8 right-8">
                @if($buku->tersedia > 0)
                    <span class="bg-green-100 text-green-600 px-4 py-2 rounded-2xl font-black text-xs uppercase tracking-widest border border-green-200">
                        ● Tersedia: {{ $buku->tersedia }}
                    </span>
                @else
                    <span class="bg-red-100 text-red-600 px-4 py-2 rounded-2xl font-black text-xs uppercase tracking-widest border border-red-200">
                        ○ Stok Habis
                    </span>
                @endif
            </div>

            {{-- Bagian Kiri: Sampul & Visual --}}
            <div class="w-full md:w-80 shrink-0">
                <div class="group relative">
                    <img src="{{ $buku->image ? asset('storage/bukus/' . $buku->image) : 'https://via.placeholder.com/300x400' }}" 
                         class="w-full rounded-[35px] shadow-2xl border border-gray-50 object-cover aspect-3/4 group-hover:scale-[1.02] transition-transform duration-500">
                </div>
                
                {{-- ISBN Card --}}
                <div class="mt-8 p-5 bg-gray-50 rounded-[25px] border border-dashed border-gray-200 flex items-center gap-4">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm text-gray-400">
                        <i class="fas fa-barcode"></i>
                    </div>
                    <div>
                        <p class="text-[9px] text-gray-400 uppercase font-black tracking-widest">Nomor ISBN</p>
                        <p class="text-gray-800 font-mono font-bold text-sm">{{ $buku->isbn ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
            
            {{-- Bagian Kanan: Info Detail --}}
            <div class="flex-1">
                <div class="mb-6">
                    <span class="inline-block bg-yellow-400 text-black text-[10px] font-black px-4 py-1 rounded-lg uppercase tracking-widest mb-4 shadow-sm">
                        {{ $buku->kategori ?? 'Umum' }}
                    </span>
                    <h1 class="text-4xl md:text-5xl font-black text-gray-900 uppercase leading-[1.1] mb-3">
                        {{ $buku->judul_buku }}
                    </h1>
                    <p class="text-xl text-gray-400 font-medium italic">Ditulis oleh <span class="text-gray-600 font-bold not-italic underline decoration-yellow-400 decoration-4 underline-offset-4">{{ $buku->nama_penulis ?? $buku->penulis }}</span></p>
                </div>

                {{-- Specs Grid --}}
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mb-10">
                    <div class="p-4 border border-gray-50 rounded-2xl bg-gray-50/30">
                        <p class="text-[9px] text-gray-400 font-black uppercase mb-1 italic">Penerbit</p>
                        <p class="text-gray-800 font-bold truncate">{{ $buku->penerbit ?? '-' }}</p>
                    </div>
                    <div class="p-4 border border-gray-50 rounded-2xl bg-gray-50/30">
                        <p class="text-[9px] text-gray-400 font-black uppercase mb-1 italic">Tahun Terbit</p>
                        <p class="text-gray-800 font-bold">
                            {{ $buku->tanggal_terbit ? \Carbon\Carbon::parse($buku->tanggal_terbit)->format('Y') : '-' }}
                        </p>
                    </div>
                    <div class="p-4 border border-yellow-100 rounded-2xl bg-yellow-50/50">
                        <p class="text-[9px] text-yellow-600 font-black uppercase mb-1 italic text-center">Lokasi Rak</p>
                        <p class="text-yellow-700 font-black text-xl text-center">{{ $buku->nomor_rak }}</p>
                    </div>
                </div>

                {{-- Deskripsi/Ringkasan --}}
                <div class="mb-10">
                    <h3 class="font-black text-gray-800 uppercase text-xs tracking-widest mb-4 flex items-center gap-2">
                         Ringkasan Cerita <span class="h-px flex-1 bg-gray-100"></span>
                    </h3>
                    <p class="text-gray-600 leading-relaxed text-sm md:text-base text-justify">
                        {{ $buku->ringkasan ?? $buku->deskripsi ?? 'Belum ada ringkasan informasi untuk buku ini.' }}
                    </p>
                </div>

                {{-- Footer Action --}}
                <div class="pt-6 border-t border-gray-50 flex flex-wrap gap-4 mt-auto">
                    @if(auth()->user()->role === 'admin')
                        {{-- TOMBOL KHUSUS ADMIN --}}
                        <a href="{{ route('bukus.edit', $buku->id) }}" 
                           class="bg-black text-white px-10 py-4 rounded-2xl font-black shadow-xl hover:bg-gray-800 transition-all flex items-center gap-3 text-sm">
                            <i class="fas fa-edit text-yellow-400"></i> EDIT DATA KOLEKSI
                        </a>
                        
                        <form action="{{ route('bukus.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini selamanya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="border-2 border-red-500 text-red-500 hover:bg-red-500 hover:text-white px-10 py-4 rounded-2xl font-black transition-all text-sm uppercase">
                                Hapus Buku
                            </button>
                        </form>
                    @else
                        {{-- TOMBOL KHUSUS USER --}}
                        @if($buku->tersedia > 0)
                            <button onclick="openBookingModal('{{ $buku->id }}', '{{ $buku->judul_buku }}')" 
                                    class="bg-gray-800 text-white px-12 py-5 rounded-[25px] font-black uppercase text-sm hover:bg-black transition-all shadow-xl shadow-gray-200 flex items-center gap-3">
                                Pinjam Buku Sekarang <i class="fas fa-arrow-right text-yellow-400"></i>
                            </button>
                        @else
                            <button disabled class="bg-gray-100 text-gray-400 px-12 py-5 rounded-[25px] font-black uppercase text-sm cursor-not-allowed">
                                Buku Tidak Tersedia
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        {{-- Footer Timestamp --}}
        <div class="mt-8 flex justify-between items-center px-4">
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest italic">
                Sistem Perpustakaan Digital - Duck Library
            </p>
            <p class="text-gray-300 text-[10px]">
                Updated: {{ $buku->updated_at->diffForHumans() }}
            </p>
        </div>
    </div>
</div>

{{-- SCRIPT JAVASCRIPT UNTUK MODAL PINJAM --}}
<script>
function openBookingModal(bukuId, judul) {
    Swal.fire({
        title: '<span class="text-lg font-black uppercase tracking-tight">Konfirmasi Peminjaman</span>',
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
                    <div class="bg-yellow-50 p-3 rounded-xl border border-yellow-100">
                        <p class="text-[10px] text-yellow-700 font-bold leading-tight">
                            ⚠️ INFO: Pastikan mengembalikan buku sebelum tanggal estimasi untuk menghindari denda Rp 2.000/hari.
                        </p>
                    </div>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'AJUKAN SEKARANG',
        cancelButtonText: 'BATAL',
        confirmButtonColor: '#1f2937',
        preConfirm: () => {
            const tglPinjam = document.getElementById('tgl_pinjam').value;
            const tglKembali = document.getElementById('tgl_kembali').value;
            
            if (!tglPinjam || !tglKembali) {
                Swal.showValidationMessage('Harap lengkapi tanggal!');
            }
            if (new Date(tglKembali) <= new Date(tglPinjam)) {
                Swal.showValidationMessage('Tanggal kembali harus setelah tanggal pinjam!');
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
</script>
@endsection
@extends('layouts.user')

@section('title', 'Pinjamanku - Duck Library')

@section('content')
<div class="p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tight">Pinjamanku 📖</h1>
        <p class="text-gray-500">Pantau status buku yang kamu pinjam di sini.</p>
    </div>

    <!-- 🔥 SEARCH + FILTER -->
    <div class="flex flex-col md:flex-row items-center gap-4 mb-6">

        <!-- SEARCH -->
        <div class="relative flex-1 w-full">
            <input type="text" 
                   id="searchInput"
                   placeholder="Cari judul buku atau rak..." 
                   class="w-full p-3 pr-12 rounded-2xl border-2 border-gray-100 focus:border-yellow-400 focus:outline-none shadow-sm text-sm transition-all">
            
            <div class="absolute right-5 top-3.5 text-gray-400">
                <i class="fas fa-search"></i>
            </div>
        </div>

        <!-- FILTER -->
        <div class="flex gap-2 flex-wrap">
            <button class="filter-btn active" data-status="all">Semua</button>
            <button class="filter-btn" data-status="pending">Pending</button>
            <button class="filter-btn" data-status="pinjam">Dipinjam</button>
            <button class="filter-btn" data-status="kembali">Selesai</button>
        </div>

    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-[30px] shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 uppercase text-[10px] font-black tracking-widest text-gray-400">
                    <th class="p-6">Buku</th>
                    <th class="p-6 text-center">Tgl Pinjam</th>
                    <th class="p-6 text-center">Estimasi / Tgl Kembali</th>
                    <th class="p-6 text-center">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pinjams as $pinjam)
                <tr class="pinjam-item border-b border-gray-50 last:border-0 hover:bg-gray-50/50 transition"
                    data-status="{{ $pinjam->status }}">

                    <!-- BUKU -->
                    <td class="p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-16 bg-gray-100 rounded-lg overflow-hidden shadow-sm">
                                @if($pinjam->buku->image)
                                    <img src="{{ asset('storage/bukus/' . $pinjam->buku->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-300">
                                        <i class="fas fa-book"></i>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <div class="font-black text-gray-800 uppercase text-sm">
                                    {{ $pinjam->buku->judul_buku }}
                                </div>
                                <div class="text-[10px] text-yellow-600 font-bold mt-1 uppercase">
                                    Rak: {{ $pinjam->buku->nomor_rak }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- TANGGAL -->
                    <td class="p-6 text-center text-sm font-bold text-gray-600">
                        {{ $pinjam->tanggal_pinjam ? $pinjam->tanggal_pinjam->format('d M Y') : '-' }}
                    </td>

                    <!-- KEMBALI -->
                    <td class="p-6 text-center">
                        <div class="text-sm font-bold text-gray-600">
                            @if($pinjam->status == 'kembali')
                                {{ $pinjam->tanggal_kembali_real ? $pinjam->tanggal_kembali_real->format('d M Y') : $pinjam->updated_at->format('d M Y') }}
                            @else
                                {{ $pinjam->tanggal_kembali_estimasi ? $pinjam->tanggal_kembali_estimasi->format('d M Y') : '-' }}
                            @endif
                        </div>

                        @if($pinjam->status == 'kembali' && $pinjam->denda > 0)
                            <div class="mt-2 text-red-500 text-[10px] font-black">
                                DENDA: Rp {{ number_format($pinjam->denda, 0, ',', '.') }}
                            </div>
                        @endif
                    </td>

                    <!-- STATUS -->
                    <td class="p-6 text-center">
                        @if($pinjam->status == 'pending')
                            <span class="bg-blue-50 text-blue-500 text-[10px] font-black px-4 py-1.5 rounded-full uppercase italic">
                                ⏳ Pending
                            </span>
                        @elseif($pinjam->status == 'pinjam')
                            <span class="bg-yellow-50 text-yellow-600 text-[10px] font-black px-4 py-1.5 rounded-full uppercase">
                                📖 Dipinjam
                            </span>
                        @else
                            <span class="bg-green-50 text-green-600 text-[10px] font-black px-4 py-1.5 rounded-full uppercase">
                                ✅ Selesai
                            </span>
                        @endif
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-20 text-center text-gray-400">
                        Kamu belum meminjam buku.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 🔥 STYLE -->
<style>
.filter-btn {
    padding: 8px 18px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    background: white;
    color: #9ca3af;
    border: 2px solid #f3f4f6;
    cursor: pointer;
    transition: all 0.3s ease;
}
.filter-btn:hover {
    border-color: #facc15;
    color: #854d0e;
}
.filter-btn.active {
    background: #facc15;
    border-color: #facc15;
    color: #000;
}
</style>

<!-- 🔥 SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('searchInput');
    const rows = document.querySelectorAll('.pinjam-item');
    const buttons = document.querySelectorAll('.filter-btn');

    let currentStatus = 'all';

    function filterData() {
        const keyword = input.value.toLowerCase();

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const status = row.getAttribute('data-status');

            const matchSearch = text.includes(keyword);
            const matchStatus = currentStatus === 'all' || status === currentStatus;

            row.style.display = (matchSearch && matchStatus) ? '' : 'none';
        });
    }

    input.addEventListener('input', filterData);

    buttons.forEach(btn => {
        btn.addEventListener('click', function () {
            buttons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            currentStatus = this.getAttribute('data-status');
            filterData();
        });
    });
});
</script>

@endsection
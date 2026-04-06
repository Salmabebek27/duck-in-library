@extends('layouts.admin')

@section('title', 'Data Peminjaman - Duck In Library')

@section('content')
<div class="p-6">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 uppercase tracking-tighter">Daftar Transaksi Peminjaman 🦆</h2>
        <p class="text-gray-500 text-sm">Kelola pesanan booking dan pengembalian buku di sini.</p>
    </div>

    <div class="flex flex-col md:flex-row items-center gap-4 mb-6">
        <div class="relative flex-1 w-full">
            <input type="text" 
                   id="searchInput"
                   placeholder="Cari nama peminjam, buku, atau rak..." 
                   class="w-full p-3 pr-12 rounded-2xl border-2 border-gray-100 focus:border-yellow-400 focus:outline-none shadow-sm text-sm transition-all">
            <div class="absolute right-5 top-3.5 text-gray-400">
                <i class="fas fa-search"></i>
            </div>
        </div>

        <div class="flex gap-2 flex-wrap">
            <button class="filter-btn active" data-status="all">Semua</button>
            <button class="filter-btn" data-status="pending">Pending</button>
            <button class="filter-btn" data-status="pinjam">Dipinjam</button>
            <button class="filter-btn" data-status="kembali">Selesai</button>
        </div>
    </div>

    <div class="bg-white rounded-[35px] shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="p-5 font-black text-gray-400 text-[10px] uppercase tracking-widest">Peminjam</th>
                        <th class="p-5 font-black text-gray-400 text-[10px] uppercase tracking-widest">Informasi Buku</th>
                        <th class="p-5 font-black text-gray-400 text-[10px] uppercase tracking-widest">Tgl Pinjam</th>
                        <th class="p-5 font-black text-gray-400 text-[10px] uppercase tracking-widest">Status</th>
                        <th class="p-5 font-black text-gray-400 text-[10px] uppercase tracking-widest text-center">Aksi Manajerial</th>
                    </tr>
                </thead>
                <tbody id="pinjamTableBody">
                    @include('pinjams._list')
                </tbody>
            </table>
        </div>
    </div>
</div>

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

<script>
document.addEventListener('DOMContentLoaded', function () {

    console.log("PINJAM SEARCH FIXED ✅");

    let searchValue = '';
    let statusValue = 'all';
    let timer;

    function fetchPinjam() {
        clearTimeout(timer);

        timer = setTimeout(() => {
            console.log("FETCH KEJALAN:", searchValue, statusValue);

            fetch(`/pinjams?search=${encodeURIComponent(searchValue)}&status=${statusValue}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.text())
            .then(html => {
                document.getElementById('pinjamTableBody').innerHTML = html;
            });
        }, 300);
    }

    // 🔥 FIX PALING PENTING
    document.addEventListener('keyup', function(e) {
        if (e.target && e.target.id === 'searchInput') {
            searchValue = e.target.value;
            fetchPinjam();
        }
    });

    // FILTER
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            statusValue = this.dataset.status;
            fetchPinjam();
        });
    });

});
</script>

@endsection
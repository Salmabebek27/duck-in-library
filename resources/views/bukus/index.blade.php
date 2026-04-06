@extends('layouts.admin')

@section('title', 'Data Buku - Duck In Library')

@section('content')
<div class="p-6">
    {{-- Header & Search --}}
    <div class="flex items-center gap-4 mb-6">
        <div class="relative flex-1">
            <input type="text" 
       id="searchInput"
       onkeyup="handleSearch(this.value)"
       placeholder="Ketik Judul, Penulis, atau Rak untuk pencarian otomatis..." 
       class="w-full p-3 pr-12 rounded-full border-2 border-yellow-400 focus:outline-none shadow-sm text-sm">
            <div class="absolute right-5 top-3 text-gray-400">
                <i class="fas fa-search text-lg"></i>
            </div>
        </div>

        <a href="{{ route('bukus.create') }}" class="bg-yellow-400 hover:bg-yellow-500 text-black px-6 py-3 rounded-full font-bold shadow-sm transition-all flex items-center gap-2 whitespace-nowrap text-sm">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>

    {{-- Container Utama --}}
    <div class="bg-white rounded-[30px] p-8 shadow-sm min-h-125 border border-gray-100">
        <div id="bookContainer">
            @include('bukus._book_list')
        </div>
    </div>
</div>

<script>
window.addEventListener('load', function() {
    const inputSearch = document.getElementById('searchInput');
    const container = document.getElementById('bookContainer');

    console.log("SEARCH READY");

    let searchTimer;

function handleSearch(query) {
    console.log("SEARCH:", query);

    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        fetch(`/bukus?search=${encodeURIComponent(query)}`)
            .then(res => res.text())
            .then(html => {
                document.getElementById('bookContainer').innerHTML = html;
            })
            .catch(err => console.error(err));
    }, 300);
}
});
</script>
@endsection
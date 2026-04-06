@extends('layouts.admin')

@section('title', 'Edit Buku - Duck In Library')

@section('content')
<div class="p-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('bukus.index') }}" class="text-gray-500 hover:text-black transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Edit Data Buku</h2>
    </div>

    <div class="bg-white rounded-[30px] p-10 shadow-sm border border-gray-100">
        {{-- Flash Error Message --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-full mb-4 text-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('bukus.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- Judul Buku --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Judul Buku</label>
                    <input type="text" name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku) }}" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">
                </div>

                {{-- ISBN (INI YANG BARU) --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $buku->isbn) }}"
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm" placeholder="978-...">
                </div>

                {{-- Nama Penulis --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Nama Penulis</label>
                    <input type="text" name="nama_penulis" value="{{ old('nama_penulis', $buku->nama_penulis) }}" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">
                </div>

                {{-- Penerbit (INI YANG BARU) --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">
                </div>

                {{-- Kategori (INI YANG BARU) --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Kategori</label>
                    <select name="kategori" class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">
                        <option value="Novel" {{ $buku->kategori == 'Novel' ? 'selected' : '' }}>Novel</option>
                        <option value="Sains" {{ $buku->kategori == 'Sains' ? 'selected' : '' }}>Sains</option>
                        <option value="Teknologi" {{ $buku->kategori == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Sejarah" {{ $buku->kategori == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                        <option value="Lainnya" {{ $buku->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                {{-- Tanggal Terbit --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Tanggal Terbit</label>
                    <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', $buku->tanggal_terbit) }}"
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">
                </div>

                {{-- Stok (INI YANG BARU) --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Total Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" required min="0"
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">
                </div>

                {{-- Penempatan Rak --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Penempatan Rak</label>
                    <input type="text" name="nomor_rak" value="{{ old('nomor_rak', $buku->nomor_rak) }}" required
                           class="w-full p-3 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">
                </div>

                {{-- Ringkasan --}}
                <div class="md:col-span-2 space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Ringkasan Buku</label>
                    <textarea name="ringkasan" rows="5"
                              class="w-full p-5 rounded-[25px] border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm">{{ old('ringkasan', $buku->ringkasan) }}</textarea>
                </div>

                {{-- Edit Sampul --}}
                <div class="md:col-span-2 space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Ganti Sampul (Biarkan kosong jika tidak diubah)</label>
                    <div class="flex flex-col md:flex-row gap-6 items-center bg-gray-50 p-6 rounded-[25px] border border-gray-100">
                        @if($buku->image)
                            <div class="text-center">
                                <p class="text-[10px] text-gray-400 mb-2 uppercase font-bold tracking-wider">Sampul Saat Ini</p>
                                <img src="{{ asset('storage/bukus/' . $buku->image) }}" class="h-32 rounded-lg shadow-md border-2 border-white object-cover">
                            </div>
                        @endif
                        
                        <div class="relative flex-1 w-full text-center">
                            <input type="file" name="image" id="imageInput" accept="image/*" class="hidden" onchange="previewImage(this)">
                            <label for="imageInput" class="w-full flex flex-col items-center justify-center gap-2 p-6 rounded-[20px] border-2 border-dashed border-yellow-400 bg-white cursor-pointer hover:bg-yellow-50 transition shadow-sm">
                                <i class="fas fa-sync-alt text-yellow-600 text-2xl"></i>
                                <span id="fileName" class="text-gray-600 font-medium text-sm text-center">Klik untuk ganti sampul baru...</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('bukus.index') }}" class="px-8 py-3 rounded-full font-bold text-gray-500 hover:bg-gray-100 transition">Batal</a>
                <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black px-10 py-3 rounded-full font-bold shadow-md transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        const fileName = document.getElementById('fileName');
        if (file) {
            fileName.textContent = file.name;
        }
    }
</script>
@endsection
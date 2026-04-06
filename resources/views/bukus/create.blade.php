@extends('layouts.admin')

@section('title', 'Tambah Buku Baru - Duck In Library')

@section('content')
<div class="p-6">
    {{-- Header Section --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('bukus.index') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow-sm text-gray-500 hover:text-yellow-500 transition">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800 uppercase tracking-tight">Tambah Koleksi Buku 🦆</h2>
    </div>

    <div class="bg-white rounded-[30px] p-10 shadow-sm border border-gray-100">
        {{-- Form Action ke Store (Bukan Update) --}}
        <form action="{{ route('bukus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Judul Buku --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Judul Buku</label>
                    <input type="text" name="judul_buku" value="{{ old('judul_buku') }}" required
                           class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50"
                           placeholder="Masukkan judul buku lengkap...">
                </div>

                {{-- ISBN --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn') }}"
                           class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50"
                           placeholder="Contoh: 978-602-...">
                </div>

                {{-- Nama Penulis --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Nama Penulis</label>
                    <input type="text" name="nama_penulis" value="{{ old('nama_penulis') }}" required
                           class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50"
                           placeholder="Siapa penulisnya?">
                </div>

                {{-- Penerbit --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}"
                           class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50"
                           placeholder="Nama penerbit...">
                </div>

                {{-- Kategori --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Kategori</label>
                    <select name="kategori" class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50 appearance-none cursor-pointer">
                        <option value="">Pilih Kategori</option>
                        <option value="Novel" {{ old('kategori') == 'Novel' ? 'selected' : '' }}>Novel</option>
                        <option value="Sains" {{ old('kategori') == 'Sains' ? 'selected' : '' }}>Sains</option>
                        <option value="Teknologi" {{ old('kategori') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Sejarah" {{ old('kategori') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                    </select>
                </div>

                {{-- Tanggal Terbit --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Tanggal Terbit</label>
                    <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit') }}"
                           class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50">
                </div>

                {{-- Stok Buku --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Total Stok</label>
                    <input type="number" name="stok" value="{{ old('stok') }}" required min="1"
                           class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50"
                           placeholder="Jumlah total buku...">
                </div>

                {{-- Penempatan Rak --}}
                <div class="space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Penempatan Rak</label>
                    <input type="text" name="nomor_rak" value="{{ old('nomor_rak') }}" required
                           class="w-full p-4 rounded-full border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50"
                           placeholder="Contoh: A001, B005...">
                </div>

                {{-- Ringkasan --}}
                <div class="md:col-span-2 space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Ringkasan Buku</label>
                    <textarea name="ringkasan" rows="4"
                              class="w-full p-6 rounded-[25px] border-2 border-gray-100 focus:border-yellow-400 focus:outline-none transition shadow-sm bg-gray-50/50"
                              placeholder="Tuliskan sinopsis singkat buku ini...">{{ old('ringkasan') }}</textarea>
                </div>

                {{-- Upload Sampul --}}
                <div class="md:col-span-2 space-y-2">
                    <label class="font-bold text-gray-700 ml-2">Sampul Buku</label>
                    <div class="flex flex-col items-center justify-center gap-4 bg-gray-50 p-8 rounded-[30px] border-2 border-dashed border-gray-200 hover:border-yellow-400 transition-all group">
                        <input type="file" name="image" id="imageInput" accept="image/*" class="hidden" onchange="previewImage(this)">
                        
                        <label for="imageInput" class="cursor-pointer text-center">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-3 group-hover:scale-110 transition-transform">
                                <i class="fas fa-cloud-upload-alt text-yellow-500 text-2xl"></i>
                            </div>
                            <p id="fileName" class="text-gray-600 font-medium">Klik atau seret gambar ke sini</p>
                            <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mt-1">PNG, JPG up to 2MB</p>
                        </label>

                        {{-- Preview Area --}}
                        <div id="previewContainer" class="hidden mt-2 animate-bounce-in">
                            <img id="imagePreview" src="#" alt="Preview" class="h-44 rounded-xl shadow-lg border-4 border-white object-cover">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="mt-12 flex justify-end gap-4 border-t border-gray-50 pt-10">
                <a href="{{ route('bukus.index') }}" class="px-10 py-4 rounded-full font-bold text-gray-400 hover:bg-gray-100 transition uppercase tracking-widest text-xs">
                    Batal
                </a>
                <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-black px-14 py-4 rounded-full font-black shadow-xl shadow-yellow-100 hover:shadow-yellow-200 transition-all transform hover:-translate-y-1 uppercase tracking-widest text-xs">
                    Simpan Koleksi Baru
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        const fileName = document.getElementById('fileName');
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('previewContainer');

        if (file) {
            fileName.textContent = file.name;
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('hidden');
                container.classList.add('flex');
            }
            reader.readAsDataURL(file);
        }
    }
</script>

<style>
    .animate-bounce-in {
        animation: bounceIn 0.5s ease-out;
    }
    @keyframes bounceIn {
        0% { transform: scale(0.8); opacity: 0; }
        70% { transform: scale(1.05); }
        100% { transform: scale(1); opacity: 1; }
    }
</style>
@endsection
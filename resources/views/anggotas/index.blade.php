@extends('layouts.admin')

@section('title', 'Kelola Anggota - Duck In Library')

@section('content')
<div class="p-6">
    {{-- STEP 1: NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div id="successAlert" class="mb-6 flex items-center justify-between p-4 bg-green-100 border-2 border-green-500 text-green-700 rounded-[25px] shadow-sm animate-bounce-short">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center shadow-sm">
                    <i class="fas fa-check text-sm"></i>
                </div>
                <div>
                    <p class="font-black text-xs uppercase tracking-wider leading-none">Berhasil!</p>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            </div>
            <button onclick="document.getElementById('successAlert').remove()" class="text-green-700 hover:rotate-90 transition-transform duration-300">
                <i class="fas fa-times-circle text-2xl"></i>
            </button>
        </div>
    @endif

    {{-- HEADER & SEARCH --}}
    <div class="flex flex-col md:flex-row items-center gap-4 mb-6">
        <div class="relative flex-1 w-full">
            <input type="text" id="searchAnggota" 
                   placeholder="Cari nama, username, atau email anggota..." 
                   class="w-full p-4 pr-12 rounded-full border-2 border-yellow-400 focus:outline-none shadow-sm text-sm font-medium">
            <div class="absolute right-5 top-4 text-yellow-500">
                <i class="fas fa-search text-lg"></i>
            </div>
        </div>

        <a href="{{ route('anggotas.create') }}" 
           class="bg-yellow-400 hover:bg-yellow-500 text-black px-8 py-4 rounded-full font-black shadow-md hover:shadow-lg transition-all flex items-center gap-2 whitespace-nowrap text-xs uppercase tracking-widest">
            <i class="fas fa-user-plus text-sm"></i> Tambah Anggota
        </a>
    </div>

    {{-- TABLE CONTAINER --}}
    <div class="bg-white rounded-[40px] p-8 shadow-sm min-h-[400px] border border-gray-50">
        <div id="anggotaContainer">
            @include('anggotas._anggota_list')
        </div>
    </div>
</div>

{{-- MODAL DETAIL --}}
<div id="modalDetail" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40" onclick="closeModal()"></div>

    <div class="flex items-center justify-center min-h-screen p-4 text-center">
        <div class="relative z-50 bg-white rounded-[50px] max-w-2xl w-full p-10 shadow-2xl overflow-hidden border-8 border-gray-50">
            
            <div class="flex justify-between items-start mb-8">
                <div class="flex items-center gap-5 text-left">
                    <div id="modalInitial" class="w-20 h-20 bg-yellow-400 rounded-[30px] flex items-center justify-center text-3xl font-black text-white shadow-xl rotate-3"></div>
                    <div>
                        <h3 id="modalName" class="text-3xl font-black text-gray-900 uppercase leading-none mb-1"></h3>
                        <span id="modalID" class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg font-mono font-bold text-xs"></span>
                    </div>
                </div>
                <button onclick="closeModal()" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-50 text-gray-400 hover:text-black transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left mb-8">
                <div class="p-5 bg-gray-50 rounded-[25px] border border-gray-100">
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-[0.2em] mb-1">Email Address</p>
                    <p id="modalEmail" class="text-gray-700 font-bold break-all"></p>
                </div>
                <div class="p-5 bg-gray-50 rounded-[25px] border border-gray-100">
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-[0.2em] mb-1">Username</p>
                    <p id="modalUsername" class="text-gray-700 font-bold"></p>
                </div>
            </div>

            <div class="text-left">
                <h4 class="font-black text-gray-800 mb-4 flex items-center gap-2 uppercase text-xs tracking-widest">
                    <i class="fas fa-history text-yellow-500"></i> Aktivitas Peminjaman
                </h4>
                <div id="historiContainer" class="max-h-60 overflow-y-auto space-y-3 pr-2 custom-scrollbar">
                    {{-- Data Histori Load via AJAX --}}
                </div>
            </div>

            <div class="mt-10">
                <button onclick="closeModal()" 
                        class="w-full bg-black text-white font-black py-4 rounded-full hover:scale-[1.02] transition-transform uppercase tracking-widest text-xs shadow-lg">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Animasi Notifikasi */
    @keyframes bounce-short {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-bounce-short {
        animation: bounce-short 0.5s ease-out;
    }

    /* Scrollbar Cantik untuk Modal */
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #fbbf24;
        border-radius: 10px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Search AJAX
    const searchInput = document.getElementById('searchAnggota');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            let query = this.value;
            fetch(`{{ route('anggotas.index') }}?search=${query}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                document.getElementById('anggotaContainer').innerHTML = html;
            });
        });
    }

    // 2. Auto-hide Alert Sukses (4 Detik)
    const successAlert = document.getElementById('successAlert');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = "all 0.5s ease";
            successAlert.style.opacity = "0";
            successAlert.style.transform = "translateX(20px)";
            setTimeout(() => successAlert.remove(), 500);
        }, 4000);
    }
});

// 3. Modal Detail Function
function showDetail(id, name, no_anggota, email, username) {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalID').innerText = no_anggota || 'NO-ID';
    document.getElementById('modalEmail').innerText = email;
    document.getElementById('modalUsername').innerText = username;
    document.getElementById('modalInitial').innerText = name.charAt(0).toUpperCase();

    const container = document.getElementById('historiContainer');
    container.innerHTML = `<div class="text-center py-6"><i class="fas fa-circle-notch fa-spin text-yellow-500 text-2xl"></i></div>`;

    document.getElementById('modalDetail').classList.remove('hidden');

    const urlFetch = `{{ url('/anggotas') }}/${id}/histori`;

    fetch(urlFetch, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.length === 0) {
            container.innerHTML = `
                <div class="border-2 border-dashed border-gray-100 rounded-[30px] p-8 text-center bg-gray-50/50">
                    <i class="fas fa-ghost text-gray-200 text-3xl mb-2"></i>
                    <p class="text-gray-400 text-[10px] font-black uppercase tracking-widest italic">Belum ada riwayat.</p>
                </div>`;
        } else {
            let html = '';
            data.forEach(item => {
                let badgeColor = item.status === 'kembali' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600';
                html += `
                    <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-300">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-[11px] font-black text-gray-800 uppercase leading-none mb-1">${item.buku.judul_buku}</p>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">
                                    ${new Date(item.created_at).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'})}
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest ${badgeColor}">${item.status}</span>
                    </div>`;
            });
            container.innerHTML = html;
        }
    })
    .catch(err => {
        container.innerHTML = `<p class="text-red-500 text-center text-[10px] py-4 font-black">GAGAL MEMUAT DATA.</p>`;
    });
}

function closeModal() {
    document.getElementById('modalDetail').classList.add('hidden');
}
</script>
@endsection
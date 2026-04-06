<nav id="sidebar" class="navsidebar1">

    <button id="toggleBtn" class="self-end p-3 text-2xl text-black">
        <i class="fas fa-th-large"></i>
    </button>
    
    <div class="sidebar-menu space-y-4 mt-4">

        <a href="{{ route('dashboard') }}"
           class="asidebar {{ Request::is('dashboard*') ? 'active' : '' }}">
            <i class="fas fa-user text-xl"></i>
            <span>Profile Admin</span>
        </a>

        <a href="{{ route('bukus.index') }}"
           class="asidebar {{ Request::is('bukus*') ? 'active' : '' }}">
            <i class="fas fa-book text-xl"></i>
            <span>Data Buku</span>
        </a>

        <a href="{{ route('anggotas.index') }}"
           class="asidebar {{ Request::is('anggota*') ? 'active' : '' }}">
            <i class="fas fa-users text-xl"></i>
            <span>Kelola Anggota</span>
        </a>

        <a href="{{ route('pinjams.index') }}"
           class="asidebar {{ Request::is('pinjams*') ? 'active' : '' }}">
            <i class="fas fa-exchange-alt text-xl"></i>
            <span>Peminjaman</span>
        </a>

        <a href="{{ route('help') }}"
           class="asidebar {{ Request::is('help*') ? 'active' : '' }}">
            <i class="fas fa-question-circle text-xl"></i>
            <span>Help</span>
        </a>

        <a href="{{ route('admin.feedback') }}"
   class="asidebar {{ Request::is('admin/masukan*') ? 'active' : '' }}">
    <i class="fas fa-comment-dots text-xl"></i>
    <span>Lihat Masukan</span>
</a>

        <a href="#" id="openSearch" class="asidebar">
            <i class="fas fa-search text-xl"></i>
            <span>Search</span>
        </a>

    </div>
</nav>

<div id="searchModal" class="fixed inset-0 z-[1000] hidden bg-black/50 backdrop-blur-sm flex items-start justify-center pt-20 px-4">
    <div class="bg-white w-full max-w-2xl rounded-[30px] shadow-2xl overflow-hidden border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex items-center gap-4">
            <i class="fas fa-search text-gray-400 text-xl"></i>
            <input type="text" id="searchInput" placeholder="Cari buku atau anggota..." 
                   class="w-full border-none focus:ring-0 text-lg font-bold text-gray-700 outline-none" autocomplete="off">
            <button id="closeSearch" class="text-gray-400 hover:text-black transition">
                <i class="fas fa-times-circle text-2xl"></i>
            </button>
        </div>
        <div id="searchResults" class="max-h-[400px] overflow-y-auto p-4 space-y-2">
            <p class="text-center text-gray-400 py-10 font-black uppercase text-[10px] tracking-widest italic">Ketik sesuatu... 🦆</p>
        </div>
    </div>
</div>

<style>
    .navsidebar1 {
        transition: width 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .navsidebar1.collapsed {
        width: 60px;
    }

    .sidebar-menu {
        transition: transform 0.3s ease, opacity 0.3s ease;
        transform-origin: left;
    }

    .navsidebar1.collapsed .sidebar-menu {
        transform: translateX(-260px);
        opacity: 0;
        pointer-events: none;
    }

    .asidebar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 14px;
        color: black;
        transition: all 0.2s ease;
        white-space: nowrap;
        text-decoration: none;
    }

    .asidebar:hover {
        background-color: rgba(0,0,0,0.05);
    }

    .asidebar.active {
        background-color: #FDE68A;
        font-weight: bold;
    }

    .asidebar i {
        width: 24px;
        text-align: center;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle Sidebar
        const btn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        if (btn && sidebar) {
            btn.onclick = function () {
                sidebar.classList.toggle('collapsed');
            };
        }

        // Search Modal Logic
        const searchModal = document.getElementById('searchModal');
        const openSearch = document.getElementById('openSearch');
        const closeSearch = document.getElementById('closeSearch');
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');

        if(openSearch) {
            openSearch.onclick = (e) => {
                e.preventDefault();
                searchModal.classList.remove('hidden');
                searchInput.focus();
            };
        }

        if(closeSearch) {
            closeSearch.onclick = () => searchModal.classList.add('hidden');
        }

        window.addEventListener('click', (e) => {
            if(e.target == searchModal) {
                searchModal.classList.add('hidden');
            }
        });

        // Live Search AJAX
        let timeout = null;
        searchInput.oninput = function() {
            clearTimeout(timeout);
            let q = this.value;

            if(q.length < 2) {
                searchResults.innerHTML = '<p class="text-center text-gray-400 py-10 font-black uppercase text-[10px] tracking-widest italic">Ketik minimal 2 karakter... 🦆</p>';
                return;
            }

            timeout = setTimeout(async () => {
                try {
                    const res = await fetch(`/admin/search-universal?q=${q}`);
                    const data = await res.json();
                    let html = '';

                    // Hasil Buku
                    if(data.bukus && data.bukus.length > 0) {
                        html += '<div class="px-4 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Buku</div>';
                        data.bukus.forEach(b => {
                            html += `<a href="/bukus" class="flex items-center gap-3 p-3 hover:bg-yellow-50 rounded-2xl transition">
                                <div class="text-yellow-500"><i class="fas fa-book"></i></div>
                                <div>
                                    <p class="font-black text-sm text-gray-800 uppercase leading-none">${b.judul_buku}</p>
                                    <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase italic">RAK: ${b.nomor_rak}</p>
                                </div>
                            </a>`;
                        });
                    }

                    // Hasil Anggota
                    if(data.users && data.users.length > 0) {
                        html += '<div class="px-4 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest mt-4 italic">Anggota</div>';
                        data.users.forEach(u => {
                            html += `<a href="/anggotas" class="flex items-center gap-3 p-3 hover:bg-blue-50 rounded-2xl transition">
                                <div class="text-blue-500"><i class="fas fa-user"></i></div>
                                <div>
                                    <p class="font-black text-sm text-gray-800 uppercase leading-none">${u.name}</p>
                                    <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase italic">ID: ${u.nomor_anggota || u.username}</p>
                                </div>
                            </a>`;
                        });
                    }

                    // Hasil Transaksi
                    if(data.pinjams && data.pinjams.length > 0) {
                        html += '<div class="px-4 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest mt-4 italic">Transaksi</div>';
                        data.pinjams.forEach(p => {
                            html += `<a href="/pinjams" class="flex items-center gap-3 p-3 hover:bg-green-50 rounded-2xl transition">
                                <div class="text-green-500"><i class="fas fa-exchange-alt"></i></div>
                                <div>
                                    <p class="font-black text-xs text-gray-800 uppercase leading-none">${p.user.name}</p>
                                    <p class="text-[9px] text-gray-400 font-bold mt-1 uppercase italic">${p.buku.judul_buku} (${p.status})</p>
                                </div>
                            </a>`;
                        });
                    }

                    searchResults.innerHTML = html || '<p class="text-center text-gray-400 py-10 font-black text-[10px] uppercase tracking-widest italic">Gak nemu... 🦆</p>';

                } catch (err) {
                    console.error("Error search:", err);
                }
            }, 300);
        };
    });
</script>
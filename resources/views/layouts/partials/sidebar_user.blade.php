<nav id="sidebar" class="navsidebar1">

    <button id="toggleBtn" class="self-end p-3 text-2xl text-black">
        <i class="fas fa-th-large"></i>
    </button>
    
    <div class="sidebar-menu space-y-3 mt-4">

        <a href="{{ route('user.katalog') }}"
           class="asidebar {{ Request::is('katalog*') ? 'active' : '' }}">
            <i class="fas fa-book-open text-lg"></i>
            <span>Katalog Buku</span>
        </a>

        <a href="{{ route('pinjams.index') }}"
           class="asidebar {{ Request::is('pinjams*') ? 'active' : '' }}">
            <i class="fas fa-history text-lg"></i>
            <span>Pinjamanku</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="asidebar {{ Request::is('profile*') ? 'active' : '' }}">
            <i class="fas fa-user-circle text-lg"></i>
            <span>Profil Saya</span>
        </a>

        <a href="{{ route('help') }}"
           class="asidebar {{ Request::is('help*') ? 'active' : '' }}">
            <i class="fas fa-question-circle text-lg"></i>
            <span>Bantuan</span>
        </a>

        <a href="#" id="openSearchUser" class="asidebar">
            <i class="fas fa-search text-lg"></i>
            <span>Search</span>
        </a>

        <a href="{{ route('feedback.create') }}" 
   class="asidebar {{ Request::is('feedback*') ? 'active' : '' }}">
    <i class="fas fa-comment-dots text-xl"></i>
    <span>Kritik & Saran</span>
</a>

    </div>
</nav>

<div id="searchModalUser" class="fixed inset-0 z-[999] hidden bg-black/50 backdrop-blur-sm flex items-start justify-center pt-20 px-4">
    <div class="bg-white w-full max-w-2xl rounded-[30px] shadow-2xl overflow-hidden border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex items-center gap-4">
            <i class="fas fa-search text-gray-400 text-xl"></i>
            <input type="text" id="searchInputUser" placeholder="Cari judul buku atau penulis..." 
                   class="w-full border-none focus:ring-0 text-lg font-bold text-gray-700 outline-none" autocomplete="off">
            <button id="closeSearchUser" class="text-gray-400 hover:text-black transition">
                <i class="fas fa-times-circle text-2xl"></i>
            </button>
        </div>
        <div id="searchResultsUser" class="max-h-[400px] overflow-y-auto p-4 space-y-2">
            <p class="text-center text-gray-400 py-10 font-black uppercase text-[10px] tracking-widest italic">Cari buku favoritmu... 🦆</p>
        </div>
    </div>
</div>

<style>
.navsidebar1 {
    transition: width 0.3s ease;
    display: flex;
    flex-direction: column;
}

/* collapse */
.navsidebar1.collapsed {
    width: 60px;
}

/* menu animasi */
.sidebar-menu {
    transition: transform 0.3s ease, opacity 0.3s ease;
    transform-origin: left;
}

.navsidebar1.collapsed .sidebar-menu {
    transform: translateX(-260px);
    opacity: 0;
    pointer-events: none;
}

/* 🔥 style utama */
.asidebar {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
    border-radius: 14px;
    font-size: 14px;
    color: #111;
    transition: all 0.2s ease;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
}

/* hover */
.asidebar:hover {
    background-color: rgba(0,0,0,0.06);
}

/* active */
.asidebar.active {
    background-color: #FDE68A;
    font-weight: 600;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

/* icon */
.asidebar i {
    width: 24px;
    text-align: center;
    font-size: 18px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Sidebar Toggle Logic
    const btn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar');

    if (btn && sidebar) {
        btn.onclick = function () {
            sidebar.classList.toggle('collapsed');
        };
    }

    // 2. Logic Search Modal User
    const modal = document.getElementById('searchModalUser');
    const openBtn = document.getElementById('openSearchUser');
    const closeBtn = document.getElementById('closeSearchUser');
    const input = document.getElementById('searchInputUser');
    const results = document.getElementById('searchResultsUser');

    if(openBtn) {
        openBtn.onclick = (e) => {
            e.preventDefault();
            modal.classList.remove('hidden');
            input.focus();
        };
    }

    if(closeBtn) {
        closeBtn.onclick = () => modal.classList.add('hidden');
    }
    
    window.onclick = (e) => { if(e.target == modal) modal.classList.add('hidden'); };

    // 3. AJAX Live Search (Panggil route yang udah diperbaiki tadi)
    let timeout = null;
    input.oninput = function() {
        clearTimeout(timeout);
        let q = this.value;
        if(q.length < 2) return;

        timeout = setTimeout(async () => {
            try {
                const res = await fetch(`/admin/search-universal?q=${q}`);
                const data = await res.json();
                let html = '';

                if(data.bukus && data.bukus.length > 0) {
                    html += '<div class="px-4 py-2 text-[10px] font-black text-gray-400 uppercase tracking-widest italic border-b border-gray-50 mb-2">Ditemukan</div>';
                    data.bukus.forEach(b => {
                        html += `
                        <a href="/katalog/${b.id}" class="flex items-center gap-3 p-3 hover:bg-yellow-50 rounded-2xl transition group">
                            <div class="bg-yellow-100 p-2 rounded-lg text-yellow-600 group-hover:bg-yellow-200"><i class="fas fa-book"></i></div>
                            <div>
                                <p class="font-black text-sm text-gray-800 uppercase leading-none">${b.judul_buku}</p>
                                <p class="text-[10px] text-gray-400 font-bold mt-1 uppercase">${b.nama_penulis} • RAK ${b.nomor_rak}</p>
                            </div>
                        </a>`;
                    });
                }

                results.innerHTML = html || '<p class="text-center text-gray-400 py-10 font-black text-[10px] uppercase tracking-widest italic">Buku gak ada... 🦆</p>';
            } catch (err) {
                console.error("Search error:", err);
            }
        }, 300);
    };
});
</script>
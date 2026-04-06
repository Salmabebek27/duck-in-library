<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styledbadmin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/formadmin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @keyframes bounce-short { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .animate-bounce-short { animation: bounce-short 0.5s ease-out; }
        #searchResults::-webkit-scrollbar { width: 5px; }
        #searchResults::-webkit-scrollbar-thumb { background: #fbbf24; border-radius: 10px; }
    </style>
</head>
<body class="layouut">
    @include('layouts.partials.header')
    <div class="main-wrapper">
        <aside>@include('layouts.partials.sidebar')</aside>
        <main id="content" class="p-6 transition-all duration-300">
            @yield('content')
        </main>
    </div>

    <div id="modalDetailNotif" class="fixed inset-0 z-[999] hidden flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModalNotif()"></div>
        <div class="relative bg-white rounded-[30px] shadow-2xl max-w-lg w-full p-8 transform transition-all border-t-8 border-yellow-400">
            <h3 id="detailTitle" class="text-2xl font-black text-gray-800 uppercase mb-4 tracking-tight"></h3>
            <p id="detailMessage" class="text-gray-600 leading-relaxed mb-6"></p>
            <button onclick="closeModalNotif()" class="w-full bg-black text-white font-bold py-3 rounded-full hover:scale-105 transition">OK, MENGERTI</button>
        </div>
    </div>

    <script src="{{ asset('js/scriptadmin.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const notifBtn = document.getElementById('notifButton');
        const notifMenu = document.getElementById('notifMenu');
        const userBtn = document.getElementById('userMenuButton');
        const userMenu = document.getElementById('userMenu');

        if (notifBtn) {
            notifBtn.onclick = function (e) {
                e.stopPropagation();
                notifMenu.classList.toggle('hidden');
                if (userMenu) userMenu.classList.add('hidden');
            };
        }
        if (userBtn) {
            userBtn.onclick = function (e) {
                e.stopPropagation();
                userMenu.classList.toggle('hidden');
                if (notifMenu) notifMenu.classList.add('hidden');
            };
        }
        window.onclick = function () {
            if (notifMenu) notifMenu.classList.add('hidden');
            if (userMenu) userMenu.classList.add('hidden');
        };
    });

    async function bukaNotif(id, title, message) {
    // 1. Tampilkan Modal
    document.getElementById('detailTitle').innerText = title;
    document.getElementById('detailMessage').innerText = message;
    document.getElementById('modalDetailNotif').classList.remove('hidden');
    
    try {
        // 2. Kirim status "read" ke Database
        const response = await fetch(`/notifications/${id}/read`, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                'Content-Type': 'application/json' 
            }
        });

        if (response.ok) {
            // 3. Update tampilan item di menu dropdown (bikin pudar)
            const item = document.getElementById(`notif-item-${id}`);
            if(item) {
                item.style.background = 'transparent';
                item.style.borderLeft = 'none';
                item.style.opacity = '0.5';
            }
            
            // 4. LOGIKA PENTING: Kurangi / Hilangkan Angka Merah (Badge)
            const badge = document.getElementById('badgeNotif');
            if(badge) {
                let count = parseInt(badge.innerText);
                if(count <= 1) {
                    badge.remove(); // Kalau tinggal 1, hapus bulatannya
                } else {
                    badge.innerText = count - 1; // Kalau banyak, kurangi angkanya
                }
            }
        }
    } catch (err) { 
        console.error("Gagal update notif:", err); 
    }
}
    function closeModalNotif() { document.getElementById('modalDetailNotif').classList.add('hidden'); }
    let searchTimer;

window.handleSearch = function(query) {
    console.log("SEARCH:", query);

    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        fetch(`/bukus?search=${encodeURIComponent(query)}`)
            .then(res => res.text())
            .then(html => {
                const container = document.getElementById('bookContainer');
                if (container) {
                    container.innerHTML = html;
                }
            })
            .catch(err => console.error(err));
    }, 300);
};
    </script>
</body>
</html>
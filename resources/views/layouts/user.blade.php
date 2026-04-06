<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styledbadmin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/formadmin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="layouut">

<header>
  <div class="div1">
    <img alt="Logo duck" class="img-logobebek" src="{{ asset('img/bebek.jpg') }}"/>
    <h1 class="h1">Welcome {{ Auth::user()->username }} to DUCK IN LIBRARY</h1>
  </div>
  <div class="div2" style="display: flex; align-items: center; gap: 15px;">
    
    {{-- Notifikasi Dropdown --}}
    <div style="position: relative;">
        <button id="notifButton" type="button" style="background: none; border: none; cursor: pointer; color: white; font-size: 1.1rem;">
            <i class="fas fa-bell"></i>
            @php $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->where('is_read', false)->count(); @endphp
            @if($unreadCount > 0)
                <span id="badgeNotif" style="position: absolute; top: -5px; right: -5px; background: red; color: white; font-size: 9px; padding: 1px 4px; border-radius: 50%; font-weight: bold;">{{ $unreadCount }}</span>
            @endif
        </button>

        <div id="notifMenu" class="hidden" style="position: absolute; right: 0; top: 35px; width: 300px; background: white; color: black; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 1000; padding: 10px; border: 1px solid #eee;">
            <p style="font-weight: 800; border-bottom: 1px solid #eee; font-size: 12px; margin-bottom: 8px; padding-bottom: 5px; color: #333; text-transform: uppercase;">Notifikasi</p>
            <div style="max-height: 300px; overflow-y: auto;">
                @php $notifs_db = \App\Models\Notification::where('user_id', Auth::id())->latest()->take(10)->get(); @endphp
                @forelse($notifs_db as $n)
                    <div onclick="bukaNotif({{ $n->id }}, '{{ $n->title }}', '{{ $n->message }}')" 
                         style="padding: 10px; border-radius: 8px; margin-bottom: 5px; cursor: pointer; transition: 0.2s; border-bottom: 1px solid #f9f9f9; {{ !$n->is_read ? 'background: #fffbeb; border-left: 4px solid #fbbf24;' : 'opacity: 0.7;' }}"
                         class="hover:bg-gray-50 item-notif" id="notif-item-{{ $n->id }}">
                        <strong style="font-size: 11px; display: block; color: #111;">{{ $n->title }}</strong>
                        <span style="font-size: 10px; color: #666; display: block; line-height: 1.3;">{{ Str::limit($n->message, 50) }}</span>
                    </div>
                @empty
                    <p style="font-size: 11px; color: #999; text-align: center; padding: 10px 0;">Tidak ada notifikasi</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- User Profile Dropdown --}}
    <button aria-controls="userMenu" aria-expanded="false" aria-haspopup="true" class="buttonSuperadmin" id="userMenuButton" type="button">
      <span>{{ Auth::user()->username }}</span>
      <i class="fas fa-chevron-down"></i>
    </button>
    <div aria-labelledby="userMenuButton" class="div3 hidden" id="userMenu" role="menu" tabindex="-1">
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
      <button class="button-logout" role="menuitem" tabindex="0" type="button" onclick="confirmLogout()">Logout</button>
    </div>
  </div>
</header>

{{-- Modal Detail Notifikasi --}}
<div id="modalDetailNotif" class="fixed inset-0 z-[2000] hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-[30px] shadow-2xl overflow-hidden border border-gray-100">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 id="detailTitle" class="text-sm font-black uppercase tracking-widest text-gray-800">Detail</h3>
            <button onclick="closeModalNotif()" class="text-gray-400 hover:text-black transition">
                <i class="fas fa-times-circle text-2xl"></i>
            </button>
        </div>
        <div class="p-10">
            <div id="detailMessage" class="text-gray-700 leading-relaxed text-xl font-medium italic"></div>
        </div>
        <div class="p-6 bg-gray-50 text-right">
            <button onclick="closeModalNotif()" class="bg-black text-white px-6 py-2 rounded-full font-bold text-xs uppercase tracking-widest">Tutup</button>
        </div>
    </div>
</div>

<div class="main-wrapper">
    <aside>
        @include('layouts.partials.sidebar_user')
    </aside>

    <main id="content" class="p-6 transition-all duration-300">
        {{-- Flash Alert Success --}}
        @if(session('success'))
            <div id="flash-alert" style="background: #10b981; color: white; padding: 15px; border-radius: 12px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; font-weight: bold;">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" style="background: none; border: none; color: white; cursor: pointer;"><i class="fas fa-times"></i></button>
            </div>
        @endif

        {{-- Konten Halaman --}}
        @yield('content')

        
    </main>
</div>

<script>
    // Toggle Menus
    document.getElementById('notifButton').addEventListener('click', e => {
        e.stopPropagation();
        document.getElementById('notifMenu').classList.toggle('hidden');
        document.getElementById('userMenu').classList.add('hidden');
    });

    document.getElementById('userMenuButton').addEventListener('click', e => {
        e.stopPropagation();
        document.getElementById('userMenu').classList.toggle('hidden');
        document.getElementById('notifMenu').classList.add('hidden');
    });

    window.onclick = () => {
        document.getElementById('notifMenu').classList.add('hidden');
        document.getElementById('userMenu').classList.add('hidden');
    };

    // Notifikasi Logic
    async function bukaNotif(id, title, message) {
        document.getElementById('detailTitle').innerText = title;
        document.getElementById('detailMessage').innerText = message;
        document.getElementById('modalDetailNotif').classList.remove('hidden');

        try {
            const response = await fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            });

            if (response.ok) {
                const item = document.getElementById(`notif-item-${id}`);
                if(item) {
                    item.style.background = 'transparent';
                    item.style.borderLeft = 'none';
                    item.style.opacity = '0.5';
                }
                
                const badge = document.getElementById('badgeNotif');
                if(badge) {
                    let count = parseInt(badge.innerText);
                    if(count <= 1) badge.remove();
                    else badge.innerText = count - 1;
                }
            }
        } catch (err) { console.error(err); }
    }

    function closeModalNotif() {
        document.getElementById('modalDetailNotif').classList.add('hidden');
    }

    // Logout Confirmation
    function confirmLogout() {
        Swal.fire({ 
            title: 'Logout?', 
            text: "Kamu harus login lagi nanti untuk akses perpustakaan.",
            icon: 'warning', 
            showCancelButton: true, 
            confirmButtonColor: '#000000',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal',
            borderRadius: '20px'
        }).then((result) => { 
            if (result.isConfirmed) document.getElementById('logout-form').submit(); 
        })
    }

    // Auto-hide alert setelah 5 detik
    setTimeout(() => {
        const alert = document.getElementById('flash-alert');
        if(alert) alert.style.display = 'none';
    }, 5000);
</script>
</body>
</html>
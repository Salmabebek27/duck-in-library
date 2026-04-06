<header>
  <div class="div1">
    <img alt="Logo duck" class="img-logobebek" src="{{ asset('img/bebek.jpg') }}"/>
    <h1 class="h1">Welcome admin {{ Auth::user()->username }} to DUCK IN LIBRARY</h1>
  </div>
  <div class="div2" style="display: flex; align-items: center; gap: 15px;">
    
    <div style="position: relative;">
        <button id="notifButton" type="button" style="background: none; border: none; cursor: pointer; color: white; font-size: 1.1rem;">
            <i class="fas fa-bell"></i>
            @php 
                $unreadCount = \App\Models\Notification::where('user_id', Auth::id())
                                ->where('is_read', false)->count(); 
            @endphp
            @if($unreadCount > 0)
                <span id="badgeNotif" style="position: absolute; top: -5px; right: -5px; background: red; color: white; font-size: 9px; padding: 1px 4px; border-radius: 50%; font-weight: bold;">{{ $unreadCount }}</span>
            @endif
        </button>

        <div id="notifMenu" class="hidden" style="position: absolute; right: 0; top: 35px; width: 300px; background: white; color: black; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 1000; padding: 10px; border: 1px solid #eee;">
            <p style="font-weight: 800; border-bottom: 1px solid #eee; font-size: 12px; margin-bottom: 8px; padding-bottom: 5px; color: #333; text-transform: uppercase;">Aktivitas Perpus</p>
            <div style="max-height: 300px; overflow-y: auto;">
                @php 
                    $notifs_admin = \App\Models\Notification::where('user_id', Auth::id())
                                    ->latest()->take(10)->get(); 
                @endphp
                @forelse($notifs_admin as $n)
                    <div onclick="bukaNotif({{ $n->id }}, '{{ $n->title }}', '{{ $n->message }}')" 
                         style="padding: 10px; border-radius: 8px; margin-bottom: 5px; cursor: pointer; border-bottom: 1px solid #f9f9f9; {{ !$n->is_read ? 'background: #eff6ff; border-left: 4px solid #3b82f6;' : 'opacity: 0.7;' }}"
                         class="hover:bg-gray-50" id="notif-item-{{ $n->id }}">
                        <strong style="font-size: 11px; display: block; color: #111;">{{ $n->title }}</strong>
                        <span style="font-size: 10px; color: #666; display: block; line-height: 1.3;">{{ $n->message }}</span>
                    </div>
                @empty
                    <p style="font-size: 11px; color: #999; text-align: center; padding: 10px;">Belum ada aktivitas</p>
                @endforelse
            </div>
        </div>
    </div>

    <button aria-controls="userMenu" aria-expanded="false" aria-haspopup="true"
      class="buttonSuperadmin" id="userMenuButton" type="button">
      <span>{{ Auth::user()->username }}</span>
      <i class="fas fa-chevron-down"></i>
    </button>
    <div aria-labelledby="userMenuButton" class="div3 hidden" id="userMenu" role="menu" tabindex="-1">
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
      <button class="button-logout" role="menuitem" tabindex="0" type="button" onclick="confirmLogout()">Logout</button>
    </div>
  </div>
</header>
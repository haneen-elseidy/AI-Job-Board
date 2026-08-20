<style>
    .notif-wrapper { position: relative; display: inline-block; margin-inline-end: 20px;}
    .notif-bell { font-size: 24px; color: var(--text-secondary); cursor: pointer; position: relative; padding: 5px; transition: 0.2s;}
    .notif-bell:hover { color: var(--accent-primary); }
    .notif-badge { position: absolute; top: -2px; right: -2px; background: var(--danger); color: white; font-size: 10px; font-weight: bold; padding: 2px 5px; border-radius: 10px; line-height: 1; border: 2px solid white;}
    .notif-dropdown { position: absolute; top: 100%; left: -10px; width: 320px; background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1px solid var(--border-color); z-index: 100; display: none; flex-direction: column; overflow: hidden; margin-top: 10px;}
    .notif-header { padding: 15px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; font-weight: 700; color: var(--text-primary); }
    .notif-body { max-height: 350px; overflow-y: auto; }
    .notif-item { padding: 15px; border-bottom: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 5px; text-decoration: none; color: var(--text-primary); transition: 0.2s; }
    .notif-item:hover { background: #f8fafc; }
    .notif-item.unread { background: #eff6ff; }
    .notif-title { font-size: 13px; font-weight: 700; margin: 0; color: var(--text-primary);}
    .notif-text { font-size: 12px; color: var(--text-secondary); margin: 0; line-height: 1.4; }
    .notif-time { font-size: 11px; color: var(--text-tertiary); }
</style>

<div class="notif-wrapper">
    <div class="notif-bell" onclick="document.getElementById('notifDropdown').style.display = document.getElementById('notifDropdown').style.display === 'flex' ? 'none' : 'flex'">
        <i class='bx bxs-bell'></i>
        @if(Auth::user()->unreadNotifications->count() > 0)
            <span class="notif-badge">{{ Auth::user()->unreadNotifications->count() }}</span>
        @endif
    </div>
    
    <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-header">
            الإشعارات
            @if(Auth::user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.read') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:var(--accent-primary); font-size:12px; font-weight:600; cursor:pointer;">تحديد كمقروء</button>
                </form>
            @endif
        </div>
        <div class="notif-body">
            @forelse(Auth::user()->notifications()->take(5)->get() as $notification)
                <a href="{{ $notification->data['url'] ?? '#' }}" class="notif-item {{ $notification->read_at ? '' : 'unread' }}">
                    <h4 class="notif-title">{{ $notification->data['title'] ?? 'إشعار' }}</h4>
                    <p class="notif-text">{{ $notification->data['message'] ?? '' }}</p>
                    <span class="notif-time">{{ $notification->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <div style="padding: 30px 20px; text-align: center; color: var(--text-tertiary); font-size: 13px;">
                    <i class='bx bx-bell-off' style="font-size: 30px; margin-bottom: 10px; display: block;"></i>
                    لا توجد إشعارات حالياً.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('click', function(event) {
        var wrapper = document.querySelector('.notif-wrapper');
        var dropdown = document.getElementById('notifDropdown');
        if (dropdown && !wrapper.contains(event.target)) {
            dropdown.style.display = 'none';
        }
    });
</script>

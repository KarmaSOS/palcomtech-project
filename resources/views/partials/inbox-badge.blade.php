{{-- Red counter for unread inbox notifications. Place inside a "relative" link. --}}
@auth
    @php $unreadInbox = auth()->user()->unreadNotificationsCount(); @endphp
    @if($unreadInbox > 0)
        <span class="absolute -top-1.5 -right-1.5 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white shadow-sm">{{ $unreadInbox > 9 ? '9+' : $unreadInbox }}</span>
    @endif
@endauth

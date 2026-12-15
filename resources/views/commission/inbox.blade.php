<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Commission Inbox | AMAU</title>
    @include('partials.head')
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .tab-active {
            background-color: rgb(var(--s900)) !important;
            color: rgb(var(--on-strong)) !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.12);
        }
        .notif-card { transition: opacity .3s ease, transform .3s ease, max-height .35s ease, margin .35s ease, padding .35s ease; max-height: 40rem; }
        .notif-card.is-leaving { opacity: 0; transform: translateX(14px); max-height: 0; margin: 0 !important; padding-top: 0 !important; padding-bottom: 0 !important; border-width: 0; overflow: hidden; }
        .unread-dot { box-shadow: 0 0 0 4px rgba(251, 146, 60, .18); }
    </style>
</head>
<body class="text-stone-800 antialiased">
<nav class="sticky top-0 z-50 glass-nav p-4">
    <div class="max-w-4xl mx-auto flex justify-between items-center">
        <a href="/" class="text-2xl font-black tracking-tighter text-stone-900 group">
            AMAU<span class="text-orange-400 group-hover:text-orange-500 transition-colors">.</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="/profile/{{ auth()->id() }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                <i data-lucide="user" class="w-4 h-4"></i> Profile
            </a>
            @include('partials.theme-toggle')
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="p-2 rounded-xl text-stone-400 hover:text-red-500 transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</nav>
<main class="max-w-4xl mx-auto mt-8 px-4 pb-12">
    <div class="content-card rounded-[2.5rem] p-8 md:p-10">

        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between mb-10">
            <div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-300 mb-2">Workspace</p>
                <h1 class="text-4xl font-black text-stone-900 tracking-tight">Inbox</h1>
                <p class="mt-2 text-sm text-stone-500 font-medium">Manage your requests and track order notifications.</p>
            </div>
            <button type="button" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '/profile/{{ auth()->id() }}#commission'; }" class="inline-flex items-center gap-2 rounded-2xl bg-stone-50 px-5 py-3 text-xs font-black uppercase tracking-widest text-stone-500 hover:bg-stone-100 hover:text-stone-900 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
            </button>
        </div>

        {{-- Tabs --}}
        <div class="flex flex-wrap gap-2 p-1.5 bg-stone-50 rounded-[1.5rem] border border-stone-100 mb-8 w-fit">
            <button id="tab-notifications" type="button" onclick="showInboxTab('notifications')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-stone-500 transition-all duration-300">
                Notifications
                <span id="notif-badge" class="{{ $notifications->isEmpty() ? 'hidden' : '' }} inline-flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-orange-500 px-1 text-[10px] font-black text-white">{{ $notifications->count() }}</span>
            </button>
            <button id="tab-incoming" type="button" onclick="showInboxTab('incoming')" class="px-5 py-2.5 rounded-xl text-xs font-bold text-stone-500 transition-all duration-300">
                Incoming ({{ $incomingRequests->count() }})
            </button>
            <button id="tab-accepted" type="button" onclick="showInboxTab('accepted')" class="px-5 py-2.5 rounded-xl text-xs font-bold text-stone-500 transition-all duration-300">
                Accepted ({{ $acceptedRequests->count() }})
            </button>
            <button id="tab-rejected" type="button" onclick="showInboxTab('rejected')" class="px-5 py-2.5 rounded-xl text-xs font-bold text-stone-500 transition-all duration-300">
                Rejected ({{ $rejectedRequests->count() }})
            </button>
            <button id="tab-history" type="button" onclick="showInboxTab('history')" class="px-5 py-2.5 rounded-xl text-xs font-bold text-stone-500 transition-all duration-300">
                Sent ({{ $historyRequests->count() }})
            </button>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 p-4 text-xs font-bold text-emerald-600 animate-in">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-100 p-4 text-xs font-bold text-rose-600 animate-in">
                {{ session('error') }}
            </div>
        @endif

        {{-- ============ NOTIFICATIONS ============ --}}
        <div id="notifications-panel">
            <div class="flex items-center justify-between mb-5 px-1">
                <p class="text-[10px] font-black uppercase tracking-[0.25em] text-stone-300">
                    <span id="notif-count-text">{{ $notifications->count() }}</span> unread
                </p>
                <form id="read-all-form" method="POST" action="{{ route('commission.inbox.read-all') }}" data-ajax-read-all class="{{ $notifications->isEmpty() ? 'hidden' : '' }}">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-stone-100 bg-surface px-4 py-2 text-[10px] font-black uppercase tracking-widest text-stone-500 hover:text-stone-900 hover:border-stone-300 transition">
                        <i data-lucide="check-check" class="w-3.5 h-3.5"></i> Mark all as read
                    </button>
                </form>
            </div>

            <div id="notification-list" class="space-y-4">
                @foreach($notifications as $n)
                    @php
                        $r = $n->request;
                        $cfg = [
                            'new_request' => ['icon' => 'inbox',        'tint' => 'bg-amber-50 text-amber-600',     'label' => 'New request'],
                            'accepted'    => ['icon' => 'check-circle', 'tint' => 'bg-emerald-50 text-emerald-600', 'label' => 'Accepted'],
                            'refused'     => ['icon' => 'x-circle',     'tint' => 'bg-rose-50 text-rose-500',       'label' => 'Declined'],
                        ][$n->type];
                    @endphp
                    <div data-notification class="notif-card relative rounded-3xl border border-stone-100 bg-surface p-6 hover:border-stone-300 hover:shadow-sm">
                        <span class="unread-dot absolute left-3 top-3 h-2 w-2 rounded-full bg-orange-400" title="Unread"></span>
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 shrink-0 rounded-2xl {{ $cfg['tint'] }} flex items-center justify-center">
                                    <i data-lucide="{{ $cfg['icon'] }}" class="w-6 h-6"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">{{ $cfg['label'] }} &middot; {{ $n->at->diffForHumans() }}</p>
                                    @if($n->type === 'new_request')
                                        <h2 class="text-base font-bold text-stone-900"><span class="font-black">{{ $r->fromUser->name }}</span> sent you a request</h2>
                                    @elseif($n->type === 'accepted')
                                        <h2 class="text-base font-bold text-stone-900"><span class="font-black">{{ $r->toUser->name }}</span> accepted your request</h2>
                                    @else
                                        <h2 class="text-base font-bold text-stone-900"><span class="font-black">{{ $r->toUser->name }}</span> declined your request</h2>
                                    @endif
                                    <p class="text-xs text-stone-500 font-medium mt-0.5">{{ $r->commission->title }}</p>
                                    @if($n->type === 'new_request' && $r->description)
                                        <p class="mt-2 text-xs text-stone-400 leading-relaxed">&ldquo;{{ \Illuminate\Support\Str::limit($r->description, 110) }}&rdquo;</p>
                                    @elseif($n->type === 'refused' && $r->rejection_reason)
                                        <p class="mt-2 text-xs text-stone-400 leading-relaxed italic">Reason: &ldquo;{{ \Illuminate\Support\Str::limit($r->rejection_reason, 140) }}&rdquo;</p>
                                    @elseif($n->type === 'accepted')
                                        <p class="mt-2 text-xs text-stone-400 leading-relaxed">The artist will reach out via WhatsApp to finalize the details.</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="/commission-request/{{ $r->id }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-4 py-2.5 text-[10px] font-black uppercase tracking-widest text-white hover:bg-black transition">
                                    {{ $n->type === 'new_request' ? 'Review' : 'View order' }}
                                </a>
                                <form method="POST" action="/commission-request/{{ $r->id }}/mark-as-read" data-ajax-read class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-stone-100 bg-stone-50 px-4 py-2.5 text-[10px] font-black uppercase tracking-widest text-stone-500 hover:bg-stone-100 hover:text-stone-900 transition">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i> Mark as read
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="notif-empty" class="{{ $notifications->isEmpty() ? '' : 'hidden' }} rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                <i data-lucide="sparkles" class="w-10 h-10 text-stone-200 mx-auto mb-4"></i>
                <p class="font-display text-3xl italic text-stone-400">You&rsquo;re all caught up</p>
                <p class="mt-2 text-[10px] font-black uppercase tracking-[0.25em] text-stone-300">No unread notifications</p>
            </div>
        </div>

        {{-- ============ INCOMING (needs your answer) ============ --}}
        <div id="incoming-panel" class="hidden">
            @if($incomingRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <i data-lucide="mail-warning" class="w-10 h-10 text-stone-200 mx-auto mb-4"></i>
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No incoming requests</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($incomingRequests as $request)
                        <div class="group rounded-3xl border border-stone-100 bg-surface p-6 transition-all hover:border-stone-300 hover:shadow-sm">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-stone-50 flex items-center justify-center text-stone-400 font-black">
                                        {{ strtoupper(substr($request->fromUser->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">From Client</p>
                                            @if(!$request->owner_read)
                                                <span class="rounded-full bg-orange-500 px-2 py-0.5 text-[8px] font-black text-white uppercase tracking-tighter">New</span>
                                            @endif
                                        </div>
                                        <h2 class="text-lg font-bold text-stone-900">{{ $request->fromUser->name }}</h2>
                                        <p class="text-xs text-stone-500 font-medium">Type: {{ $request->commission->title }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="rounded-xl bg-amber-50 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-amber-600 border border-amber-100">Pending</span>
                                    <a href="/commission-request/{{ $request->id }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-5 py-2.5 text-xs font-bold text-white hover:bg-black transition shadow-lg shadow-stone-100">
                                        Details
                                    </a>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-stone-50 text-[10px] font-bold text-stone-300 uppercase tracking-widest">
                                Sent {{ $request->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ============ ACCEPTED ============ --}}
        <div id="accepted-panel" class="hidden">
            @if($acceptedRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No accepted requests yet</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($acceptedRequests as $request)
                        @php
                            $iAmArtist = $request->to_user_id === auth()->id();
                            $other = $iAmArtist ? $request->fromUser : $request->toUser;
                        @endphp
                        <div class="rounded-3xl border border-stone-100 bg-surface p-6 transition-all hover:border-emerald-200">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-400 font-black">
                                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">{{ $iAmArtist ? 'You accepted a request from' : 'Accepted by' }}</p>
                                        <h2 class="text-lg font-bold text-stone-900">{{ $other->name }}</h2>
                                        <p class="text-xs text-stone-500 font-medium">{{ $request->commission->title }}</p>
                                    </div>
                                </div>
                                <a href="/commission-request/{{ $request->id }}" class="inline-flex items-center gap-2 rounded-xl border border-stone-100 bg-surface px-5 py-2.5 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
                                    View Order
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ============ REJECTED ============ --}}
        <div id="rejected-panel" class="hidden">
            @if($rejectedRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No rejected requests</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($rejectedRequests as $request)
                        @php
                            $iAmArtist = $request->to_user_id === auth()->id();
                            $other = $iAmArtist ? $request->fromUser : $request->toUser;
                        @endphp
                        <div class="rounded-3xl border border-stone-100 bg-surface p-6 transition-all hover:border-rose-100">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-400">
                                        <i data-lucide="x-circle" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">{{ $iAmArtist ? 'You declined a request from' : 'Declined by' }}</p>
                                        <h2 class="text-lg font-bold text-stone-900">{{ $other->name }}</h2>
                                        <p class="text-xs text-stone-500 font-medium">{{ $request->commission->title }}</p>
                                    </div>
                                </div>
                                <a href="/commission-request/{{ $request->id }}" class="inline-flex items-center gap-2 rounded-xl border border-stone-100 bg-surface px-5 py-2.5 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
                                    Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ============ SENT (my outgoing orders) ============ --}}
        <div id="history-panel" class="hidden">
            @if($historyRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No outgoing orders yet</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($historyRequests as $request)
                        <div class="group rounded-3xl border border-stone-100 bg-surface p-6 transition-all hover:border-stone-300 hover:shadow-sm">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-stone-50 flex items-center justify-center text-stone-400 font-black">
                                        {{ strtoupper(substr($request->toUser->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">To Artist</p>
                                        <h2 class="text-lg font-bold text-stone-900">{{ $request->toUser->name }}</h2>
                                        <p class="text-xs text-stone-500 font-medium">Type: {{ $request->commission->title }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    @if($request->status === 'accepted')
                                        <span class="rounded-xl bg-emerald-50 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-emerald-600 border border-emerald-100">Accepted</span>
                                    @elseif($request->status === 'refused')
                                        <span class="rounded-xl bg-rose-50 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-rose-600 border border-rose-100">Rejected</span>
                                    @else
                                        <span class="rounded-xl bg-amber-50 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-amber-600 border border-amber-100">Pending</span>
                                    @endif
                                    <a href="/commission-request/{{ $request->id }}" class="inline-flex items-center gap-2 rounded-xl border border-stone-100 bg-surface px-5 py-2.5 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
                                        View Order
                                    </a>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-stone-50 text-[10px] font-bold text-stone-300 uppercase tracking-widest">
                                Sent {{ $request->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</main>
<script>
    var INBOX_TABS = ['notifications', 'incoming', 'accepted', 'rejected', 'history'];

    function showInboxTab(tab) {
        if (INBOX_TABS.indexOf(tab) === -1) tab = 'notifications';
        INBOX_TABS.forEach(function (p) {
            var panel = document.getElementById(p + '-panel');
            var btn = document.getElementById('tab-' + p);
            if (p === tab) { panel.classList.remove('hidden'); btn.classList.add('tab-active'); }
            else { panel.classList.add('hidden'); btn.classList.remove('tab-active'); }
        });
        try { history.replaceState(null, '', '#' + tab); } catch (e) {}
    }

    // Keep every counter / empty state in sync with what is left on the page
    function syncNotificationUI() {
        var left = document.querySelectorAll('#notification-list [data-notification]').length;
        document.getElementById('notif-count-text').textContent = left;
        var badge = document.getElementById('notif-badge');
        badge.textContent = left;
        badge.classList.toggle('hidden', left === 0);
        document.getElementById('notif-empty').classList.toggle('hidden', left !== 0);
        document.getElementById('read-all-form').classList.toggle('hidden', left === 0);
    }

    function removeCard(card) {
        card.classList.add('is-leaving');
        setTimeout(function () { card.remove(); syncNotificationUI(); }, 360);
    }

    function sendReadRequest(form) {
        var token = document.querySelector('meta[name="csrf-token"]').content;
        return fetch(form.action, {
            method: 'POST', // _method=PUT is inside the form data
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form),
            credentials: 'same-origin'
        });
    }

    document.addEventListener('submit', function (e) {
        var one = e.target.closest('form[data-ajax-read]');
        var all = e.target.closest('form[data-ajax-read-all]');
        if (!one && !all) return;
        e.preventDefault();
        var form = one || all;

        sendReadRequest(form).then(function (res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            if (one) {
                removeCard(one.closest('[data-notification]'));
            } else {
                document.querySelectorAll('#notification-list [data-notification]').forEach(removeCard);
            }
        }).catch(function () {
            // No JS-friendly response? Fall back to a normal form post.
            HTMLFormElement.prototype.submit.call(form);
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        var fromHash = (location.hash || '').replace('#', '');
        var start = INBOX_TABS.indexOf(fromHash) !== -1
            ? fromHash
            : '{{ $notifications->isNotEmpty() ? 'notifications' : 'incoming' }}';
        showInboxTab(start);
        lucide.createIcons();
    });
</script>
</body>
</html>

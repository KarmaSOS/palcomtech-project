<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commission Inbox | AMAU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fdfcfb;
        }
        .glass-nav {
            background: rgba(253, 252, 251, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(231, 229, 228, 0.5);
        }
        .content-card {
            background: white;
            border: 1px solid rgba(231, 229, 228, 0.6);
            box-shadow: 0 4px 20px -2px rgba(28, 25, 23, 0.03);
        }
        .tab-active {
            background-color: #1c1917 !important; /* stone-900 */
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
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
            <button type="button" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '/profile/{{ auth()->id() }}#commission'; }" class="inline-flex items-center gap-2 rounded-2xl bg-stone-50 px-5 py-3 text-xs font-bold text-stone-600 hover:bg-stone-100 transition border border-stone-100">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
            </button>
        </div>
        <div class="flex flex-wrap gap-2 p-1.5 bg-stone-50 rounded-[1.5rem] border border-stone-100 mb-8 w-fit">
            <button id="tab-incoming" onclick="showInboxTab('incoming')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300">
                Incoming ({{ $incomingRequests->count() }})
            </button>
            <button id="tab-accepted" onclick="showInboxTab('accepted')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300">
                Accepted ({{ $acceptedRequests->count() }})
            </button>
            <button id="tab-rejected" onclick="showInboxTab('rejected')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300">
                Rejected ({{ $allRejectedRequests->count() }})
            </button>
            <button id="tab-history" onclick="showInboxTab('history')" class="px-5 py-2.5 rounded-xl text-xs font-bold transition-all duration-300">
                History ({{ $historyRequests->count() }})
            </button>
        </div>
        @if(session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 p-4 text-xs font-bold text-emerald-600 animate-in fade-in slide-in-from-top-1">
                {{ session('success') }}
            </div>
        @endif
        <div id="incoming-panel">
            @if($incomingRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <i data-lucide="mail-warning" class="w-10 h-10 text-stone-200 mx-auto mb-4"></i>
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No incoming requests</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($incomingRequests as $request)
                        <div class="group rounded-3xl border border-stone-100 bg-white p-6 transition-all hover:border-stone-300 hover:shadow-sm">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-stone-50 flex items-center justify-center text-stone-400 font-black">
                                        {{ strtoupper(substr($request->fromUser->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">From Artist</p>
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
        <div id="accepted-panel" class="hidden">
            @if($acceptedRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No accepted notifications</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($acceptedRequests as $request)
                        <div class="rounded-3xl border border-stone-100 bg-white p-6 transition-all hover:border-emerald-200">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-400 font-black">
                                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">Approved By</p>
                                        <h2 class="text-lg font-bold text-stone-900">{{ $request->toUser->name }}</h2>
                                        <p class="text-xs text-stone-500 font-medium">{{ $request->commission->title }}</p>
                                    </div>
                                </div>
                                <a href="/commission-request/{{ $request->id }}" class="inline-flex items-center gap-2 rounded-xl border border-stone-100 bg-white px-5 py-2.5 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
                                    View Order
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        <div id="rejected-panel" class="hidden">
            @if($allRejectedRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No rejected notifications</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($allRejectedRequests as $request)
                        <div class="rounded-3xl border border-stone-100 bg-white p-6 {{ !$request->is_read ? 'ring-2 ring-stone-900/5 ring-offset-0 bg-stone-50/30' : '' }}">
                            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-400">
                                        <i data-lucide="x-circle" class="w-6 h-6"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">Declined By</p>
                                            @if(!$request->is_read)
                                                <span class="rounded-full bg-stone-900 px-2 py-0.5 text-[8px] font-black text-white uppercase tracking-tighter">New</span>
                                            @endif
                                        </div>
                                        <h2 class="text-lg font-bold text-stone-900">{{ $request->toUser->name }}</h2>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if(!$request->is_read)
                                        <form method="POST" action="/commission-request/{{ $request->id }}/mark-as-read" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="rounded-xl bg-stone-100 px-4 py-2 text-[10px] font-black text-stone-600 hover:bg-stone-200 transition uppercase tracking-widest">Clear</button>
                                        </form>
                                    @endif
                                    <a href="/commission-request/{{ $request->id }}" class="rounded-xl border border-stone-100 px-4 py-2 text-[10px] font-black text-stone-400 hover:text-stone-900 transition uppercase tracking-widest">Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        <div id="history-panel" class="hidden">
            @if($historyRequests->isEmpty())
                <div class="rounded-[2rem] border border-dashed border-stone-200 bg-stone-50/50 p-12 text-center">
                    <p class="text-sm font-bold text-stone-400 uppercase tracking-widest">No outgoing orders yet</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($historyRequests as $request)
                        <div class="group rounded-3xl border border-stone-100 bg-white p-6 transition-all hover:border-stone-300 hover:shadow-sm">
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
                                    <a href="/commission-request/{{ $request->id }}" class="inline-flex items-center gap-2 rounded-xl border border-stone-100 bg-white px-5 py-2.5 text-xs font-bold text-stone-600 hover:bg-stone-50 transition">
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
    function showInboxTab(tab) {
        const panels = ['incoming', 'accepted', 'rejected', 'history'];

        panels.forEach(p => {
            const panel = document.getElementById(`${p}-panel`);
            const tabBtn = document.getElementById(`tab-${p}`);

            if (p === tab) {
                panel.classList.remove('hidden');
                tabBtn.classList.add('tab-active');
            } else {
                panel.classList.add('hidden');
                tabBtn.classList.remove('tab-active');
            }
        });
    }
    document.addEventListener('DOMContentLoaded', function () {
        showInboxTab('incoming');
        lucide.createIcons();
    });
</script>
</body>
</html>

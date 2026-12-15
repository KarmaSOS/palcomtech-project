<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commission Request | AMAU</title>
    @include('partials.head')
    <script src="https://unpkg.com/lucide@latest"></script>
    
</head>
<body class="text-stone-800 antialiased">
<nav class="sticky top-0 z-50 bg-surface/80 backdrop-blur-md border-b border-stone-100 p-4">
    <div class="max-w-4xl mx-auto flex justify-between items-center">
        <a href="/" class="text-2xl font-black tracking-tighter text-stone-900 group">
            AMAU<span class="text-orange-400 group-hover:text-orange-500 transition-colors">.</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="/commission/inbox" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Inbox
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

        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between mb-10">
            <div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-300 mb-2">Order Details</p>
                <h1 class="text-3xl font-black text-stone-900 tracking-tight leading-tight">
                    Commission from {{ $request->fromUser->name }}
                </h1>
            </div>

            @php
                $statusClasses = [
                    'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                    'accepted' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                    'refused' => 'bg-rose-50 text-rose-600 border-rose-100',
                ];
                $currentStatus = $request->status;
            @endphp

            <span class="inline-flex items-center rounded-2xl border px-5 py-2 text-xs font-black uppercase tracking-widest {{ $statusClasses[$currentStatus] ?? 'bg-stone-50 text-stone-600 border-stone-100' }}">
                {{ ucfirst($currentStatus) }}
            </span>
        </div>
        @if(!empty($isUnread))
        <div id="unread-banner" class="mb-8 flex flex-col gap-3 rounded-2xl border border-amber-100 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3 text-xs font-bold text-amber-600">
                <i data-lucide="bell-ring" class="w-4 h-4"></i>
                {{ auth()->id() === $request->to_user_id ? 'New request waiting in your inbox.' : 'You have an unread update on this request.' }}
            </div>
            <form method="POST" action="/commission-request/{{ $request->id }}/mark-as-read">
                @csrf
                @method('PUT')
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-surface border border-amber-100 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-stone-600 hover:text-stone-900 transition">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i> Mark as read
                </button>
            </form>
        </div>
        @endif
        <div class="grid gap-8">
            <div class="rounded-[2rem] border border-stone-100 bg-stone-50/50 p-8">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-2xl bg-surface shadow-sm flex items-center justify-center font-black text-stone-400 border border-stone-100">
                        {{ strtoupper(substr($request->commission->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">Artist</p>
                        <p class="text-lg font-bold text-stone-900">{{ $request->commission->user->name }}</p>
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-2xl bg-surface p-5 border border-stone-100 shadow-sm">
                        <p class="text-[10px] font-black uppercase tracking-widest text-stone-300">Package</p>
                        <p class="mt-2 font-bold text-stone-800">{{ $request->commission->title }}</p>
                    </div>
                    <div class="rounded-2xl bg-surface p-5 border border-stone-100 shadow-sm">
                        <p class="text-[10px] font-black uppercase tracking-widest text-stone-300">Total Price</p>
                        <p class="mt-2 font-bold text-stone-800">Rp {{ number_format($request->commission->price, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-2xl bg-surface p-5 border border-stone-100 shadow-sm">
                        <p class="text-[10px] font-black uppercase tracking-widest text-stone-300">Submitted</p>
                        <p class="mt-2 font-bold text-stone-800">{{ $request->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            <div class="space-y-4">
                <h2 class="text-sm font-black uppercase tracking-[0.2em] text-stone-400 ml-2">Request Message</h2>
                <div class="rounded-3xl border border-stone-100 bg-surface p-8">
                    <p class="text-base leading-relaxed text-stone-600 font-medium whitespace-pre-line">
                        {{ $request->description ?: 'No additional details were provided.' }}
                    </p>
                </div>
            </div>
            @if(count($request->referenceImageUrls))
                <div class="space-y-4">
                    <h2 class="text-sm font-black uppercase tracking-[0.2em] text-stone-400 ml-2">Reference Gallery</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach($request->referenceImageUrls as $imageUrl)
                            <button type="button" onclick="openLightbox(REF_IMAGES, {{ $loop->index }})" aria-label="View reference image {{ $loop->iteration }} larger" class="block w-full group relative overflow-hidden rounded-[2rem] border border-stone-100 bg-stone-50 cursor-zoom-in transition-all hover:border-stone-300 text-left">
                                <img src="{{ $imageUrl }}" class="w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors"></div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="rounded-[2rem] border border-stone-100 bg-stone-50/50 p-8">
                <h2 class="text-xs font-black uppercase tracking-[0.2em] text-stone-400 mb-6">Client Information</h2>
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 rounded-full bg-stone-200 border-4 border-surface shadow-sm flex items-center justify-center text-stone-500 font-black">
                        {{ strtoupper(substr($request->fromUser->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xl font-bold text-stone-900">{{ $request->fromUser->name }}</p>
                        <div class="flex items-center gap-4 mt-1">
                            <div class="flex items-center gap-1.5 text-xs font-bold text-stone-400">
                                <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                                {{ $request->fromUser->wa_number ?: 'Hidden' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(auth()->id() === $request->to_user_id && $request->status === 'pending')
            <div class="mt-12 pt-10 border-t border-stone-50 flex flex-col gap-4 sm:flex-row">
                <form method="POST" action="/commission-request/{{ $request->id }}/accept" class="flex-1">
                    @csrf @method('PUT')
                    <button type="submit" class="w-full rounded-2xl bg-stone-900 px-6 py-4 text-sm font-black uppercase tracking-widest text-white hover:bg-black transition shadow-xl shadow-stone-100">
                        Accept Request
                    </button>
                </form>
                <a href="/commission-request/{{ $request->id }}/reject" class="flex-1 inline-flex items-center justify-center rounded-2xl border border-stone-100 bg-surface px-6 py-4 text-sm font-black uppercase tracking-widest text-stone-400 hover:text-rose-500 hover:border-rose-100 hover:bg-rose-50 transition">
                    Decline Request
                </a>
            </div>
        @elseif(auth()->id() === $request->from_user_id)
            <div class="mt-12 rounded-[2rem] bg-stone-900 p-8 text-stone-100">
                <div class="flex items-center gap-3 mb-2">
                    <i data-lucide="info" class="w-5 h-5 text-stone-400"></i>
                    <p class="text-xs font-black uppercase tracking-widest text-stone-400">Status Update</p>
                </div>
                <p class="text-lg font-bold">This request is currently <span class="text-orange-400">{{ ucfirst($request->status) }}</span>.</p>

                @if($request->status === 'accepted')
                    <p class="mt-3 text-sm text-stone-400 leading-relaxed font-medium">The artist has accepted your request! They will reach out to you via WhatsApp to finalize the details and payment.</p>
                @elseif($request->status === 'refused')
                    <p class="mt-3 text-sm text-stone-400 leading-relaxed font-medium">The artist has declined this request.</p>
                    @if($request->rejection_reason)
                        <div class="mt-6 rounded-2xl bg-stone-800/50 p-6 border border-stone-700/50">
                            <p class="text-[10px] font-black uppercase tracking-widest text-stone-500 mb-2">Reason Provided:</p>
                            <p class="text-sm text-stone-300 font-medium italic">"{{ $request->rejection_reason }}"</p>
                        </div>
                    @endif
                @else
                    <p class="mt-3 text-sm text-stone-400 leading-relaxed font-medium">We've notified the artist. They usually respond within 48 hours. Keep an eye on your inbox!</p>
                @endif
            </div>
        @endif
    </div>
</main>
<script>
    lucide.createIcons();
</script>
<script>
    // Reference pictures for the pop-up viewer (see partials/lightbox)
    const REF_IMAGES = @json($request->referenceImageUrls);
</script>
@include('partials.lightbox')
</body>
</html>

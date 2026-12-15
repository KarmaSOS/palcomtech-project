<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refuse Commission Request | AMAU</title>
    @include('partials.head')
    <script src="https://unpkg.com/lucide@latest"></script>
    
</head>
<body class="antialiased text-stone-800">
    <nav class="sticky top-0 z-50 glass-nav p-4">
        <div class="max-w-[1400px] mx-auto flex justify-between items-center px-4">
            <a href="/" class="text-2xl font-black tracking-tighter text-stone-900 group">
                AMAU<span class="text-stone-300 group-hover:text-stone-900 transition-colors">.</span>
            </a>
            <div class="flex items-center gap-4">
                <a href="/commission/inbox" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Inbox
                </a>
            @include('partials.theme-toggle')
</div>
        </div>
    </nav>
    <main class="max-w-[800px] mx-auto px-6 lg:px-12 mt-12 mb-20">
        <div class="settings-card rounded-[2.5rem] p-8 md:p-12">

            <div class="mb-10">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-300 mb-2">Request Management</p>
                        <h1 class="text-3xl font-black text-stone-900 tracking-tight leading-tight">Refuse Request</h1>
                        <p class="text-sm text-stone-500 mt-2 font-medium">Please provide a reason for the client before declining.</p>
                    </div>
                    <span class="inline-flex items-center rounded-2xl border border-rose-100 bg-rose-50 px-5 py-2 text-[10px] font-black uppercase tracking-widest text-rose-600">
                        Declining Order
                    </span>
                </div>
            </div>
            <div class="rounded-[2rem] border border-stone-100 bg-stone-50/50 p-8 mb-10">
                <p class="text-[10px] font-black uppercase tracking-widest text-stone-300 mb-4">Original Request</p>
                <div class="space-y-4">
                    <div>
                        <h2 class="text-xl font-bold text-stone-900 tracking-tight">{{ $request->commission->title }}</h2>
                        <p class="text-sm text-stone-500 font-medium">Requested by <span class="text-stone-900">{{ $request->fromUser->name }}</span></p>
                    </div>
                    <div class="p-4 bg-surface rounded-2xl border border-stone-100 text-sm text-stone-600 leading-relaxed font-medium italic">
                        "{{ $request->description ?: 'No message provided.' }}"
                    </div>
                </div>
            </div>
            <form method="POST" action="/commission-request/{{ $request->id }}/refuse" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="space-y-3">
                    <label for="rejection_reason" class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Rejection Reason (Optional)</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="6"
                        class="w-full rounded-[2rem] border border-stone-100 bg-stone-50/50 px-8 py-6 text-sm font-medium text-stone-900 outline-none focus:bg-surface focus:border-stone-900 focus:ring-4 focus:ring-stone-900/5 transition-all resize-none"
                        placeholder="e.g. Currently overbooked, service not available at this time..."></textarea>
                </div>
                <div class="flex flex-col gap-4 sm:flex-row pt-6 border-t border-stone-50">
                    <button type="submit" class="flex-1 rounded-2xl bg-stone-900 px-8 py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl shadow-stone-200 transition-all hover:bg-black hover:-translate-y-0.5 active:translate-y-0">
                        Submit Refusal
                    </button>
                    <a href="/commission-request/{{ $request->id }}" class="flex-1 inline-flex items-center justify-center rounded-2xl border border-stone-100 bg-surface px-8 py-4 text-xs font-black uppercase tracking-widest text-stone-400 hover:text-stone-900 hover:bg-stone-50 transition-all">
                        Cancel & Go Back
                    </a>
                </div>
            </form>
        </div>
    </main>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>

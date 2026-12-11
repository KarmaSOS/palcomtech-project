<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service | AMAU</title>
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
        .settings-card {
            background: white;
            border: 1px solid rgba(231, 229, 228, 0.6);
            box-shadow: 0 4px 20px -2px rgba(28, 25, 23, 0.03);
        }
    </style>
</head>
<body class="antialiased text-stone-800">
    <nav class="sticky top-0 z-50 glass-nav p-4">
        <div class="max-w-[1400px] mx-auto flex justify-between items-center px-4">
            <a href="/" class="text-2xl font-black tracking-tighter text-stone-900 group">
                AMAU<span class="text-stone-300 group-hover:text-stone-900 transition-colors">.</span>
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ route('profile.edit', $user->id) }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Edit
                </a>
            </div>
        </div>
    </nav>
    <main class="max-w-[900px] mx-auto px-6 lg:px-12 mt-12 mb-20">
        <div class="settings-card rounded-[2.5rem] p-8 md:p-12">

            <div class="mb-10">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-300 mb-2">Legal & Requirements</p>
                <h1 class="text-4xl font-black text-stone-900 tracking-tight">Terms of Service</h1>
                <p class="text-sm text-stone-500 mt-2 font-medium">Define the rules your clients must follow before they can request a service.</p>
            </div>
            @if(session('success'))
                <div class="mb-8 rounded-2xl bg-emerald-50 border border-emerald-100 p-5 text-xs font-bold text-emerald-600 animate-in slide-in-from-top-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            <form method="POST" action="{{ route('profile.tos.update', $user->id) }}" class="space-y-8">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <label for="terms_of_service" class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Commission Policy</label>
                    <div class="relative group">
                        <textarea id="terms_of_service" name="terms_of_service" rows="14"
                            class="w-full rounded-[2rem] border border-stone-100 bg-stone-50/50 px-8 py-8 text-sm leading-relaxed font-medium text-stone-900 outline-none focus:bg-white focus:border-stone-900 focus:ring-4 focus:ring-stone-900/5 transition-all resize-none"
                            placeholder="e.g. No refunds, Personal use only, 2-week turnaround time...">{{ old('terms_of_service', $user->terms_of_service) }}</textarea>
                    </div>
                    @error('terms_of_service')<p class="mt-2 text-xs font-bold text-rose-500 ml-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-wrap items-center gap-4 pt-6 border-t border-stone-50">
                    <button type="submit" class="rounded-2xl bg-stone-900 px-8 py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl shadow-stone-200 transition-all hover:bg-black hover:-translate-y-0.5 active:translate-y-0">
                        Publish Terms
                    </button>
                    <a href="{{ route('profile.show', $user->id) }}" class="px-6 py-4 text-xs font-black uppercase tracking-widest text-stone-400 hover:text-stone-900 transition-colors">
                        Cancel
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

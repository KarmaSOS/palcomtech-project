<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | AMAU</title>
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
                <a href="{{ route('profile.show', $user->id) }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Profile
                </a>
            @include('partials.theme-toggle')
</div>
        </div>
    </nav>
    <main class="max-w-[900px] mx-auto px-6 lg:px-12 mt-12 mb-20">
        <div class="settings-card rounded-[2.5rem] p-8 md:p-12">

            <div class="mb-12">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-300 mb-2">Account Settings</p>
                        <h1 class="text-4xl font-black text-stone-900 tracking-tight">Edit Profile</h1>
                    </div>
                    <a href="{{ route('profile.tos', $user->id) }}" class="inline-flex items-center gap-2 rounded-2xl border border-stone-100 bg-stone-50 px-5 py-3 text-xs font-bold text-stone-600 hover:bg-stone-100 transition shadow-sm">
                        <i data-lucide="file-text" class="w-4 h-4 text-stone-400"></i> Commission Terms
                    </a>
                </div>
            </div>
            @if(session('success'))
                <div class="mb-8 rounded-2xl bg-emerald-50 border border-emerald-100 p-5 text-xs font-bold text-emerald-600 animate-in fade-in slide-in-from-top-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif
            <form method="POST" action="{{ route('profile.update', $user->id) }}" enctype="multipart/form-data" class="space-y-10">
                @csrf
                @method('PUT')
                <div class="grid gap-12 lg:grid-cols-3">

                    <div class="lg:col-span-2 space-y-6">
                        <div class="space-y-2">
                            <label for="name" class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Display Name</label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm font-medium text-stone-900 outline-none focus:bg-surface focus:border-stone-900 focus:ring-4 focus:ring-stone-900/5 transition-all">
                            @error('name')<p class="mt-2 text-xs font-bold text-rose-500">{{ $message }}</p>@enderror
                        </div>
                        <div class="space-y-2">
                            <label for="username" class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Username</label>
                            <div class="relative">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-stone-300 font-bold text-sm">@</span>
                                <input id="username" name="username" value="{{ old('username', $user->username) }}"
                                    class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 pl-10 pr-5 py-4 text-sm font-medium text-stone-900 outline-none focus:bg-surface focus:border-stone-900 focus:ring-4 focus:ring-stone-900/5 transition-all"
                                    placeholder="username">
                            </div>
                            @error('username')<p class="mt-2 text-xs font-bold text-rose-500">{{ $message }}</p>@enderror
                        </div>
                        <div class="space-y-2">
                            <label for="email" class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" placeholder="you@example.com" autocomplete="email"
                                class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm font-medium text-stone-900 outline-none focus:bg-surface focus:border-stone-900 focus:ring-4 focus:ring-stone-900/5 transition-all">
                            <p class="ml-1 text-[10px] font-medium text-stone-400">Needed to reset your password. Not shown on your profile.</p>
                            @error('email')<p class="mt-2 text-xs font-bold text-rose-500">{{ $message }}</p>@enderror
                        </div>
                        <div class="space-y-2">
                            <label for="wa_number" class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">WhatsApp Number</label>
                            <input id="wa_number" name="wa_number" value="{{ old('wa_number', $user->wa_number) }}" placeholder="6281234567890"
                                class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm font-medium text-stone-900 outline-none focus:bg-surface focus:border-stone-900 focus:ring-4 focus:ring-stone-900/5 transition-all">
                            @error('wa_number')<p class="mt-2 text-xs font-bold text-rose-500">{{ $message }}</p>@enderror
                        </div>
                        <div class="space-y-2">
                            <label for="bio" class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Bio</label>
                            <textarea id="bio" name="bio" rows="5"
                                class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm font-medium text-stone-900 outline-none focus:bg-surface focus:border-stone-900 focus:ring-4 focus:ring-stone-900/5 transition-all resize-none"
                                placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')<p class="mt-2 text-xs font-bold text-rose-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="rounded-[2rem] border border-stone-100 bg-stone-50/50 p-8 text-center">
                            <div class="relative group mx-auto mb-6 w-40 h-40">
                                <div id="avatar-preview-container" class="w-full h-full rounded-3xl overflow-hidden ring-4 ring-surface shadow-xl bg-stone-200">
                                    @if($user->profile_picture)
                                        <img id="profile-preview" src="{{ asset('storage/'.$user->profile_picture) }}" class="w-full h-full object-cover">
                                    @else
                                        <div id="initial-placeholder" class="w-full h-full flex items-center justify-center text-stone-500 text-5xl font-black shadow-inner">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <img id="profile-preview" src="" class="hidden w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="absolute inset-0 rounded-3xl bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                    <i data-lucide="camera" class="text-white w-8 h-8"></i>
                                </div>
                            </div>

                            <label class="mb-4 block text-[10px] font-black uppercase tracking-widest text-stone-400">Profile Photo</label>
                            <input type="file" name="profile_picture" id="profile_picture_input" accept="image/*" class="w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-stone-900 file:text-white hover:file:bg-black transition-all cursor-pointer" />
                            @error('profile_picture')<p class="mt-2 text-xs font-bold text-rose-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-4 pt-6 border-t border-stone-50">
                    <button type="submit" class="rounded-2xl bg-stone-900 px-8 py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl shadow-stone-200 transition-all hover:bg-black hover:-translate-y-0.5 active:translate-y-0">
                        Save Changes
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
        // Image Preview Logic
        document.getElementById('profile_picture_input').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                const preview = document.getElementById('profile-preview');
                const placeholder = document.getElementById('initial-placeholder');
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>

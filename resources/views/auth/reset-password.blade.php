<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | AMAU</title>
    @include('partials.head')
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
@include('partials.theme-toggle', ['floating' => 'top-5 right-5'])
    <div class="w-full max-w-md soft-card rounded-[3rem] p-10">

        <div class="mb-10 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-stone-100 text-stone-400 mb-4">
                <i data-lucide="lock-keyhole" class="w-6 h-6"></i>
            </div>
            <h1 class="font-display text-4xl italic text-stone-800">New password</h1>
            <p class="text-sm text-stone-400 mt-2 font-medium">Choose a new password for your AMAU account.</p>
        </div>
        @if($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50/50 border border-red-100 p-4 text-[11px] font-bold uppercase tracking-wider text-red-500">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="flex items-center gap-2">
                            <i data-lucide="info" class="w-3 h-3 shrink-0"></i>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="space-y-2">
                <label for="email" class="ml-1 text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required readonly
                    class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm text-stone-700 outline-none focus:bg-surface focus:border-stone-300 focus:ring-4 focus:ring-stone-200/20 transition-all placeholder-stone-300 opacity-70">
            </div>
            <div class="space-y-2">
                <label for="password" class="ml-1 text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">New password</label>
                <input id="password" name="password" type="password" required autofocus autocomplete="new-password" minlength="6"
                    class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm text-stone-700 outline-none focus:bg-surface focus:border-stone-300 focus:ring-4 focus:ring-stone-200/20 transition-all placeholder-stone-300"
                    placeholder="At least 6 characters">
            </div>
            <div class="space-y-2">
                <label for="password_confirmation" class="ml-1 text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                    class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm text-stone-700 outline-none focus:bg-surface focus:border-stone-300 focus:ring-4 focus:ring-stone-200/20 transition-all placeholder-stone-300"
                    placeholder="Repeat the password">
            </div>
            <button type="submit" class="w-full rounded-2xl bg-stone-800 px-5 py-4 text-sm font-bold text-white shadow-lg shadow-stone-200 transition-all hover:bg-black hover:-translate-y-0.5 active:translate-y-0">
                Reset Password
            </button>
        </form>
        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-bold text-stone-800 hover:underline decoration-stone-200 underline-offset-4 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Sign In
            </a>
        </div>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>

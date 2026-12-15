<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | AMAU</title>
    @include('partials.head')
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
@include('partials.theme-toggle', ['floating' => 'top-5 right-5'])
    <div class="w-full max-w-md soft-card rounded-[3rem] p-10">

        <div class="mb-10 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-stone-100 text-stone-400 mb-4">
                <i data-lucide="key-round" class="w-6 h-6"></i>
            </div>
            <h1 class="font-display text-4xl italic text-stone-800">Forgot password?</h1>
            <p class="text-sm text-stone-400 mt-2 font-medium">Enter your email or username and we&rsquo;ll send you a link to choose a new one.</p>
        </div>
        @if(session('status'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 p-4 text-xs font-bold text-emerald-600 leading-relaxed animate-in">
                {{ session('status') }}
            </div>
        @endif
        @if(session('dev_reset_link'))
            <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-100 p-4 animate-in">
                <p class="text-[10px] font-black uppercase tracking-widest text-amber-600 mb-2">Local demo link</p>
                <a href="{{ session('dev_reset_link') }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-4 py-2.5 text-[10px] font-black uppercase tracking-widest text-white hover:bg-black transition">
                    Choose a new password <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
                <p class="mt-3 text-[10px] font-medium leading-relaxed text-stone-400">Shown here only because the app runs locally without a mail server. On a real server this link is sent by email.</p>
            </div>
        @endif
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
        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf
            <div class="space-y-2">
                <label for="login" class="ml-1 text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Email or username</label>
                <input id="login" name="login" value="{{ old('login') }}" required autofocus autocomplete="username"
                    class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm text-stone-700 outline-none focus:bg-surface focus:border-stone-300 focus:ring-4 focus:ring-stone-200/20 transition-all placeholder-stone-300"
                    placeholder="you@example.com">
            </div>
            <button type="submit" class="w-full rounded-2xl bg-stone-800 px-5 py-4 text-sm font-bold text-white shadow-lg shadow-stone-200 transition-all hover:bg-black hover:-translate-y-0.5 active:translate-y-0">
                Send Reset Link
            </button>
        </form>
        <p class="mt-6 text-center text-[11px] font-medium leading-relaxed text-stone-400">
            Only accounts with an email address can be recovered. No email on your account? Ask an admin to help.
        </p>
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

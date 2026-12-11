<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AMAU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Very soft cream to white gradient */
            background: linear-gradient(135deg, #fdfcfb 0%, #f5f5f5 100%);
        }
        .soft-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(231, 229, 228, 0.5);
            box-shadow: 0 25px 50px -12px rgba(28, 25, 23, 0.05);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md soft-card rounded-[3rem] p-10">

        <div class="mb-10 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-stone-100 text-stone-400 mb-4">
                <i data-lucide="feather" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-bold text-stone-800 tracking-tight">Welcome Back</h1>
            <p class="text-sm text-stone-400 mt-1 font-medium">Continue your creative journey</p>
        </div>
        @if($errors->any())
            <div class="mb-6 rounded-2xl bg-red-50/50 border border-red-100 p-4 text-[11px] font-bold uppercase tracking-wider text-red-500">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="flex items-center gap-2">
                            <i data-lucide="info" class="w-3 h-3"></i>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            <div class="space-y-2">
                <label for="username" class="ml-1 text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" required
                    class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm text-stone-700 outline-none focus:bg-white focus:border-stone-300 focus:ring-4 focus:ring-stone-200/20 transition-all placeholder-stone-300"
                    placeholder="Enter username">
            </div>
            <div class="space-y-2">
                <div class="flex justify-between items-center px-1">
                    <label for="password" class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400">Password</label>
                </div>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-5 py-4 text-sm text-stone-700 outline-none focus:bg-white focus:border-stone-300 focus:ring-4 focus:ring-stone-200/20 transition-all placeholder-stone-300"
                    placeholder="••••••••">
            </div>
            <button type="submit"
                class="w-full rounded-2xl bg-stone-800 px-5 py-4 text-sm font-bold text-white shadow-lg shadow-stone-200 transition-all hover:bg-black hover:-translate-y-0.5 active:translate-y-0">
                Sign In
            </button>
        </form>
        <div class="mt-10 text-center">
            <p class="text-sm text-stone-400 font-medium">
                New to AMAU?
                <a href="{{ route('register') }}" class="text-stone-800 font-bold hover:underline decoration-stone-200 underline-offset-4 transition-all">Create Account</a>
            </p>
        </div>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>

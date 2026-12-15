{{-- ============================================================
     AMAU shared <head> assets: theme (light/dark), Tailwind config,
     fonts and the global "art direction" stylesheet.
     Included by every page with @include('partials.head')
     ============================================================ --}}
<script>
    // Apply the saved theme BEFORE first paint (prevents a white flash in dark mode)
    (function () {
        try {
            var saved = localStorage.getItem('amau-theme');
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (dark) document.documentElement.classList.add('dark');
        } catch (e) {}
    })();
    function toggleTheme() {
        var root = document.documentElement;
        root.classList.add('theme-anim');
        var dark = root.classList.toggle('dark');
        try { localStorage.setItem('amau-theme', dark ? 'dark' : 'light'); } catch (e) {}
        window.setTimeout(function () { root.classList.remove('theme-anim'); }, 450);
    }
</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    // Stone palette + "surface" are driven by CSS variables, so the whole UI
    // flips between light and dark without touching every class in the markup.
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    surface: 'rgb(var(--surface) / <alpha-value>)',
                    stone: {
                        50:  'rgb(var(--s50) / <alpha-value>)',
                        100: 'rgb(var(--s100) / <alpha-value>)',
                        200: 'rgb(var(--s200) / <alpha-value>)',
                        300: 'rgb(var(--s300) / <alpha-value>)',
                        400: 'rgb(var(--s400) / <alpha-value>)',
                        500: 'rgb(var(--s500) / <alpha-value>)',
                        600: 'rgb(var(--s600) / <alpha-value>)',
                        700: 'rgb(var(--s700) / <alpha-value>)',
                        800: 'rgb(var(--s800) / <alpha-value>)',
                        900: 'rgb(var(--s900) / <alpha-value>)',
                        950: 'rgb(var(--s950) / <alpha-value>)',
                    },
                },
            },
        },
    };
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<style>
    :root {
        color-scheme: light;
        /* Warm stone scale (Tailwind "stone") */
        --s50: 250 250 249;  --s100: 245 245 244; --s200: 231 229 228; --s300: 214 211 209;
        --s400: 168 162 158; --s500: 120 113 108; --s600: 87 83 78;    --s700: 68 64 60;
        --s800: 41 37 36;    --s900: 28 25 23;    --s950: 12 10 9;
        --surface: 255 255 255;
        --on-strong: 255 255 255;      /* text colour on dark "primary" buttons */
        --hover-strong: #000000;       /* hover colour of primary buttons */
        --page-bg: #fdfcfb;
        --nav-bg: rgba(253, 252, 251, 0.78);
        --glass-bg: rgba(255, 255, 255, 0.78);
        --line: rgba(231, 229, 228, 0.7);
        --line-soft: rgba(231, 229, 228, 0.55);
        --line-strong: #e7e5e4;
        --shadow-card: 0 1px 2px rgba(28, 25, 23, 0.03), 0 10px 32px -14px rgba(28, 25, 23, 0.10);
        --shadow-hover: 0 2px 4px rgba(28, 25, 23, 0.04), 0 18px 44px -16px rgba(28, 25, 23, 0.16);
        --shadow-big: 0 30px 60px -20px rgba(28, 25, 23, 0.16);
        --accent: #fb923c;
        --atmosphere:
            radial-gradient(900px 480px at 90% -8%, rgba(251, 146, 60, 0.10), transparent 62%),
            radial-gradient(760px 460px at -8% 6%, rgba(168, 162, 158, 0.12), transparent 60%);
        --grain-opacity: 0.07;
    }
    html.dark {
        color-scheme: dark;
        --s50: 36 32 30;   --s100: 46 41 38;   --s200: 68 63 59;   --s300: 100 94 89;
        --s400: 140 133 127; --s500: 168 162 156; --s600: 197 192 187; --s700: 214 211 207;
        --s800: 231 229 226; --s900: 245 244 242; --s950: 250 250 249;
        --surface: 28 25 23;
        --on-strong: 28 25 23;
        --hover-strong: #ffffff;
        --page-bg: #12100e;
        --nav-bg: rgba(18, 16, 14, 0.74);
        --glass-bg: rgba(28, 25, 23, 0.72);
        --line: rgba(68, 64, 60, 0.62);
        --line-soft: rgba(68, 64, 60, 0.45);
        --line-strong: #443f3b;
        --shadow-card: 0 1px 2px rgba(0, 0, 0, 0.35), 0 12px 34px -14px rgba(0, 0, 0, 0.6);
        --shadow-hover: 0 2px 4px rgba(0, 0, 0, 0.4), 0 20px 48px -16px rgba(0, 0, 0, 0.75);
        --shadow-big: 0 30px 70px -20px rgba(0, 0, 0, 0.8);
        --atmosphere:
            radial-gradient(900px 480px at 90% -8%, rgba(251, 146, 60, 0.11), transparent 62%),
            radial-gradient(760px 460px at -8% 6%, rgba(120, 113, 108, 0.14), transparent 60%);
        --grain-opacity: 0.05;
    }

    /* ---------- Base ---------- */
    html { scroll-behavior: smooth; }
    body {
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: rgb(var(--s800));
        background-color: var(--page-bg);
        background-image: var(--atmosphere);
        background-attachment: fixed;
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }
    /* A whisper of paper grain, like a sheet of cotton paper */
    body::before {
        content: ""; position: fixed; inset: 0; z-index: -1; pointer-events: none;
        opacity: var(--grain-opacity);
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='2' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 .6 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>");
    }
    html.dark body::before { filter: invert(1); }
    ::selection { background: rgba(251, 146, 60, 0.28); }
    h1, h2, h3 { text-wrap: balance; }
    p { text-wrap: pretty; }
    [x-cloak] { display: none !important; }
    :focus-visible { outline: 2px solid rgba(251, 146, 60, 0.7); outline-offset: 2px; }
    input:focus-visible, textarea:focus-visible, select:focus-visible { outline: none; }
    button:not(:disabled):active { transform: scale(0.98); }
    .font-display { font-family: 'Instrument Serif', 'Times New Roman', serif; font-weight: 400; letter-spacing: -0.01em; }

    /* Slim, warm scrollbars */
    * { scrollbar-width: thin; scrollbar-color: var(--line-strong) transparent; }
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-thumb { background: var(--line-strong); border-radius: 999px; }
    ::-webkit-scrollbar-track { background: transparent; }

    /* ---------- Surfaces ---------- */
    .glass-nav {
        background: var(--nav-bg);
        -webkit-backdrop-filter: blur(14px) saturate(1.4);
        backdrop-filter: blur(14px) saturate(1.4);
        border-bottom: 1px solid var(--line-soft);
    }
    .feed-card, .content-card, .form-card, .settings-card, .profile-card, .main-card {
        background: rgb(var(--surface));
        border: 1px solid var(--line);
        box-shadow: var(--shadow-card);
    }
    .main-card { box-shadow: var(--shadow-big); }
    .soft-card {
        background: var(--glass-bg);
        -webkit-backdrop-filter: blur(22px);
        backdrop-filter: blur(22px);
        border: 1px solid var(--line-soft);
        box-shadow: var(--shadow-big);
    }
    .feed-card { transition: box-shadow .35s ease, border-color .35s ease; }
    .feed-card:hover { box-shadow: var(--shadow-hover); }

    /* Gentle entrance (fill-mode "backwards" => no lasting transform, so fixed modals keep working) */
    @keyframes amau-rise { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @keyframes amau-pop  { from { opacity: 0; transform: translateY(8px) scale(.97); } to { opacity: 1; transform: none; } }
    .feed-card, .content-card, .form-card, .settings-card, .soft-card, .profile-card { animation: amau-rise .65s cubic-bezier(.2,.8,.2,1) backwards; }
    .animate-in { animation: amau-rise .5s cubic-bezier(.2,.8,.2,1) backwards; }
    .animate-in.zoom-in-95, .modal-pop { animation: amau-pop .35s cubic-bezier(.2,.8,.2,1) backwards; }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
    }
    /* Smooth cross-fade while switching theme */
    html.theme-anim *, html.theme-anim *::before, html.theme-anim *::after {
        transition: background-color .35s ease, color .35s ease, border-color .35s ease, box-shadow .35s ease !important;
    }

    /* ---------- Dark-mode adjustments ---------- */
    /* "Primary" dark buttons become light in dark mode, so their text must flip too */
    .bg-stone-900.text-white, .bg-stone-800.text-white { color: rgb(var(--on-strong)); }
    html .hover\:bg-black:hover { background-color: var(--hover-strong); }
    html .file\:text-white::file-selector-button { color: rgb(var(--on-strong)); }
    html .hover\:file\:bg-black:hover::file-selector-button { background-color: var(--hover-strong); }
    html.dark input, html.dark textarea, html.dark select { color: rgb(var(--s900)); }
    html.dark ::placeholder { color: rgb(var(--s400)); opacity: .8; }
    html.dark img { filter: brightness(.94) contrast(1.02); }
    /* Pastel status colours -> translucent tints that sit nicely on dark */
    html.dark .bg-emerald-50 { background-color: rgb(16 185 129 / .12); }
    html.dark .border-emerald-100, html.dark .ring-emerald-100 { border-color: rgb(16 185 129 / .28); --tw-ring-color: rgb(16 185 129 / .28); }
    html.dark .hover\:border-emerald-200:hover { border-color: rgb(16 185 129 / .45); }
    html.dark .text-emerald-600, html.dark .text-emerald-400 { color: #34d399; }
    html.dark .bg-green-100, html.dark .hover\:bg-green-50:hover { background-color: rgb(34 197 94 / .14); }
    html.dark .text-green-600 { color: #4ade80; }
    html.dark .bg-rose-50, html.dark .hover\:bg-rose-50:hover, html.dark .hover\:bg-rose-100:hover { background-color: rgb(244 63 94 / .13); }
    html.dark .border-rose-100, html.dark .hover\:border-rose-100:hover, html.dark .border-red-100 { border-color: rgb(244 63 94 / .28); }
    html.dark .text-rose-500, html.dark .text-rose-600, html.dark .text-rose-400, html.dark .text-red-500 { color: #fb7185; }
    html.dark .bg-red-50\/50 { background-color: rgb(239 68 68 / .10); }
    html.dark .bg-amber-50 { background-color: rgb(245 158 11 / .12); }
    html.dark .border-amber-100 { border-color: rgb(245 158 11 / .28); }
    html.dark .text-amber-600 { color: #fbbf24; }

    /* ---------- Rich text (terms of service etc.) ---------- */
    .rich-content, .rich-editor { font-size: .9375rem; line-height: 1.75; color: rgb(var(--s700)); word-wrap: break-word; overflow-wrap: anywhere; }
    .rich-content > * + *, .rich-editor > * + * { margin-top: .85em; }
    .rich-content h1, .rich-editor h1 { font-size: 1.65rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.2; color: rgb(var(--s900)); }
    .rich-content h2, .rich-editor h2 { font-size: 1.3rem;  font-weight: 800; letter-spacing: -.015em; line-height: 1.25; color: rgb(var(--s900)); }
    .rich-content h3, .rich-editor h3 { font-size: 1.08rem; font-weight: 700; line-height: 1.3; color: rgb(var(--s900)); }
    .rich-content ul, .rich-editor ul { list-style: disc; padding-left: 1.5em; }
    .rich-content ol, .rich-editor ol { list-style: decimal; padding-left: 1.5em; }
    .rich-content li + li, .rich-editor li + li { margin-top: .3em; }
    .rich-content blockquote, .rich-editor blockquote { border-left: 3px solid var(--accent); padding: .15em 0 .15em 1em; color: rgb(var(--s600)); font-style: italic; }
    .rich-content hr, .rich-editor hr { border: 0; border-top: 1px solid var(--line-strong); margin: 1.6em 0; }
    .rich-content a, .rich-editor a { color: #ea580c; text-decoration: underline; text-underline-offset: 3px; }
    html.dark .rich-content a, html.dark .rich-editor a { color: #fdba74; }
    .rich-content b, .rich-content strong, .rich-editor b, .rich-editor strong { font-weight: 700; }
    .rich-content i, .rich-content em, .rich-editor i, .rich-editor em { font-style: italic; }
    .rich-content u, .rich-editor u { text-decoration: underline; }
    .rich-content s, .rich-content strike, .rich-editor s, .rich-editor strike { text-decoration: line-through; }
    .rich-content sub, .rich-editor sub { vertical-align: sub; font-size: .75em; }
    .rich-content sup, .rich-editor sup { vertical-align: super; font-size: .75em; }
</style>

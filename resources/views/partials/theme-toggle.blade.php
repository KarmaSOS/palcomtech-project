{{-- Light / dark switch. Usage:
     @include('partials.theme-toggle')                                  -> inline (inside a navbar)
     @include('partials.theme-toggle', ['floating' => 'top-5 right-5']) -> fixed button (pages without a navbar) --}}
@php $floatingPos = $floating ?? null; @endphp
<button type="button" onclick="toggleTheme()" aria-label="Toggle light / dark mode" title="Toggle light / dark mode"
    class="theme-toggle inline-flex items-center justify-center text-stone-400 hover:text-stone-900 transition-colors {{ $floatingPos ? 'fixed z-[60] ' . $floatingPos . ' h-10 w-10 rounded-2xl border border-stone-100 bg-surface/80 shadow-sm backdrop-blur-md' : 'p-2 rounded-xl' }}">
    <svg class="theme-sun w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
    <svg class="theme-moon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
</button>
<style>
    .theme-toggle .theme-sun { display: none; }
    html.dark .theme-toggle .theme-sun { display: block; }
    html.dark .theme-toggle .theme-moon { display: none; }
</style>

{{-- Pop-up image viewer.  Usage anywhere on a page that includes this partial:
       openLightbox(['/storage/a.jpg', '/storage/b.jpg'], 0)   // gallery, starting at index 0
       zoomImage('/storage/a.jpg')                              // single image
     Closes with Esc, the X button, or a click outside the picture. Arrow keys / swipe move between images. --}}
<div id="lightbox" class="amau-lb" hidden role="dialog" aria-modal="true" aria-label="Image viewer">
    <div class="amau-lb__backdrop" data-lb-close></div>
    <button type="button" class="amau-lb__btn amau-lb__close" data-lb-close aria-label="Close">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
    <button type="button" class="amau-lb__btn amau-lb__nav amau-lb__prev" id="lb-prev" aria-label="Previous image">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
    </button>
    <figure class="amau-lb__stage" data-lb-close>
        <img id="lb-img" alt="" draggable="false">
        <figcaption id="lb-count"></figcaption>
    </figure>
    <button type="button" class="amau-lb__btn amau-lb__nav amau-lb__next" id="lb-next" aria-label="Next image">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
    </button>
</div>
<style>
    .amau-lb { position: fixed; inset: 0; z-index: 300; display: flex; align-items: center; justify-content: center; }
    .amau-lb[hidden] { display: none; }
    .amau-lb__backdrop { position: absolute; inset: 0; background: rgba(12, 10, 9, .88); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); animation: amau-lb-fade .25s ease both; }
    .amau-lb__stage { position: relative; margin: 0; max-width: min(92vw, 1400px); max-height: 90vh; display: flex; flex-direction: column; align-items: center; justify-content: center; animation: amau-lb-pop .3s cubic-bezier(.2,.8,.2,1) both; }
    .amau-lb__stage img { max-width: 100%; max-height: 84vh; width: auto; height: auto; border-radius: 1rem; box-shadow: 0 30px 80px -20px rgba(0,0,0,.7); user-select: none; filter: none !important; }
    .amau-lb__stage figcaption { margin-top: .9rem; font-size: 11px; font-weight: 800; letter-spacing: .25em; text-transform: uppercase; color: rgba(255,255,255,.55); }
    .amau-lb__btn { position: absolute; z-index: 2; display: inline-flex; align-items: center; justify-content: center; width: 2.9rem; height: 2.9rem; border-radius: 999px; color: #fff; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.14); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); cursor: pointer; transition: background .2s ease, transform .2s ease; }
    .amau-lb__btn:hover { background: rgba(255,255,255,.22); }
    .amau-lb__close { top: 1.25rem; right: 1.25rem; }
    .amau-lb__nav { top: 50%; transform: translateY(-50%); }
    .amau-lb__nav:active { transform: translateY(-50%) scale(.96) !important; }
    .amau-lb__prev { left: 1.25rem; }
    .amau-lb__next { right: 1.25rem; }
    .amau-lb__nav[hidden] { display: none; }
    @keyframes amau-lb-fade { from { opacity: 0; } to { opacity: 1; } }
    @keyframes amau-lb-pop  { from { opacity: 0; transform: scale(.96); } to { opacity: 1; transform: none; } }
    @media (max-width: 640px) { .amau-lb__prev { left: .5rem; } .amau-lb__next { right: .5rem; } }
</style>
<script>
    (function () {
        var box = document.getElementById('lightbox');
        var img = document.getElementById('lb-img');
        var count = document.getElementById('lb-count');
        var prev = document.getElementById('lb-prev');
        var next = document.getElementById('lb-next');
        var urls = [], index = 0, lastFocus = null, touchX = null;

        function render() {
            img.src = urls[index];
            var many = urls.length > 1;
            prev.hidden = !many; next.hidden = !many;
            count.textContent = many ? (index + 1) + ' / ' + urls.length : '';
        }
        window.openLightbox = function (list, start) {
            urls = (Array.isArray(list) ? list : [list]).filter(Boolean);
            if (!urls.length) return;
            index = Math.min(Math.max(parseInt(start, 10) || 0, 0), urls.length - 1);
            lastFocus = document.activeElement;
            render();
            box.hidden = false;
            document.body.style.overflow = 'hidden';
        };
        window.closeLightbox = function () {
            if (box.hidden) return;
            box.hidden = true;
            img.removeAttribute('src');
            document.body.style.overflow = '';
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        };
        window.lightboxStep = function (d) {
            if (urls.length < 2) return;
            index = (index + d + urls.length) % urls.length;
            render();
        };
        window.zoomImage = function (url) { window.openLightbox([url], 0); };

        box.addEventListener('click', function (e) {
            // Clicking the backdrop, the close button or the empty area around the picture closes it
            if (e.target.closest('[data-lb-close]') && e.target !== img) window.closeLightbox();
        });
        prev.addEventListener('click', function (e) { e.stopPropagation(); window.lightboxStep(-1); });
        next.addEventListener('click', function (e) { e.stopPropagation(); window.lightboxStep(1); });
        document.addEventListener('keydown', function (e) {
            if (box.hidden) return;
            if (e.key === 'Escape') { e.stopPropagation(); window.closeLightbox(); }
            else if (e.key === 'ArrowLeft') window.lightboxStep(-1);
            else if (e.key === 'ArrowRight') window.lightboxStep(1);
        }, true);
        box.addEventListener('touchstart', function (e) { touchX = e.changedTouches[0].clientX; }, { passive: true });
        box.addEventListener('touchend', function (e) {
            if (touchX === null) return;
            var dx = e.changedTouches[0].clientX - touchX; touchX = null;
            if (Math.abs(dx) > 50) window.lightboxStep(dx < 0 ? 1 : -1);
        }, { passive: true });
    })();
</script>

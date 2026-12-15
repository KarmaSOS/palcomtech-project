<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service | AMAU</title>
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
                <a href="{{ route('profile.edit', $user->id) }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Edit
                </a>
            @include('partials.theme-toggle')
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
            @php
                $initialTerms = old('terms_of_service') !== null
                    ? \App\Support\HtmlSanitizer::clean(old('terms_of_service'))
                    : $user->terms_html;
            @endphp
            <form id="tos-form" method="POST" action="{{ route('profile.tos.update', $user->id) }}" class="space-y-8">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <label class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Commission Policy</label>

                    <div class="tos-editor rounded-[2rem] border border-stone-100 bg-stone-50/50 transition-all focus-within:bg-surface focus-within:border-stone-900 focus-within:ring-4 focus-within:ring-stone-900/5">

                        {{-- ===== Toolbar ===== --}}
                        <div id="tos-toolbar" class="flex flex-wrap items-center gap-1 border-b border-stone-100 px-3 py-2.5" role="toolbar" aria-label="Text formatting">
                            <select id="tb-block" class="tb-select" aria-label="Paragraph style" title="Paragraph style">
                                <option value="">Style</option>
                                <option value="p">Paragraph</option>
                                <option value="h1">Heading 1</option>
                                <option value="h2">Heading 2</option>
                                <option value="h3">Heading 3</option>
                                <option value="blockquote">Quote</option>
                            </select>
                            <select id="tb-font" class="tb-select" aria-label="Font" title="Font">
                                <option value="">Font</option>
                                <option value="Inter">Inter</option>
                                <option value="Georgia">Georgia</option>
                                <option value="Times New Roman">Times</option>
                                <option value="Trebuchet MS">Trebuchet</option>
                                <option value="Verdana">Verdana</option>
                                <option value="Courier New">Courier</option>
                            </select>
                            <select id="tb-size" class="tb-select" aria-label="Text size" title="Text size">
                                <option value="">Size</option>
                                <option value="2">Small</option>
                                <option value="3">Normal</option>
                                <option value="4">Large</option>
                                <option value="5">Larger</option>
                                <option value="6">Huge</option>
                            </select>

                            <span class="tb-sep"></span>
                            <button type="button" class="tb-btn" data-cmd="bold" title="Bold (Ctrl+B)" aria-label="Bold"><i data-lucide="bold" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="italic" title="Italic (Ctrl+I)" aria-label="Italic"><i data-lucide="italic" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="underline" title="Underline (Ctrl+U)" aria-label="Underline"><i data-lucide="underline" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="strikeThrough" title="Strikethrough" aria-label="Strikethrough"><i data-lucide="strikethrough" class="w-4 h-4"></i></button>

                            <span class="tb-sep"></span>
                            {{-- Text colour --}}
                            <div class="relative">
                                <button type="button" class="tb-btn" data-pop="pop-color" title="Text colour" aria-label="Text colour" aria-haspopup="true">
                                    <span class="flex flex-col items-center leading-none"><span class="text-[13px] font-black">A</span><span id="tb-color-bar" class="mt-0.5 h-[3px] w-4 rounded-full bg-orange-500"></span></span>
                                </button>
                                <div id="pop-color" class="tb-pop hidden">
                                    <p class="tb-pop-title">Text colour</p>
                                    <div class="tb-swatches" id="color-swatches"></div>
                                    <div class="mt-2 flex items-center justify-between gap-2">
                                        <button type="button" class="tb-chip" id="color-reset">Default</button>
                                        <label class="tb-chip cursor-pointer">Custom <input type="color" id="color-custom" class="sr-only" value="#ea580c"></label>
                                    </div>
                                </div>
                            </div>
                            {{-- Highlight --}}
                            <div class="relative">
                                <button type="button" class="tb-btn" data-pop="pop-hilite" title="Highlight" aria-label="Highlight" aria-haspopup="true"><i data-lucide="highlighter" class="w-4 h-4"></i></button>
                                <div id="pop-hilite" class="tb-pop hidden">
                                    <p class="tb-pop-title">Highlight</p>
                                    <div class="tb-swatches" id="hilite-swatches"></div>
                                    <div class="mt-2"><button type="button" class="tb-chip" id="hilite-reset">No highlight</button></div>
                                </div>
                            </div>

                            <span class="tb-sep"></span>
                            <button type="button" class="tb-btn" data-cmd="justifyLeft" data-css="1" title="Align left" aria-label="Align left"><i data-lucide="align-left" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="justifyCenter" data-css="1" title="Align centre" aria-label="Align centre"><i data-lucide="align-center" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="justifyRight" data-css="1" title="Align right" aria-label="Align right"><i data-lucide="align-right" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="justifyFull" data-css="1" title="Justify" aria-label="Justify"><i data-lucide="align-justify" class="w-4 h-4"></i></button>

                            <span class="tb-sep"></span>
                            <button type="button" class="tb-btn" data-cmd="insertUnorderedList" title="Bulleted list" aria-label="Bulleted list"><i data-lucide="list" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="insertOrderedList" title="Numbered list" aria-label="Numbered list"><i data-lucide="list-ordered" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="outdent" data-css="1" title="Decrease indent" aria-label="Decrease indent">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 6H11M21 12h-6M21 18H11M7 8l-4 4 4 4"/></svg>
                            </button>
                            <button type="button" class="tb-btn" data-cmd="indent" data-css="1" title="Increase indent" aria-label="Increase indent">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 6H11M21 12h-6M21 18H11M3 8l4 4-4 4"/></svg>
                            </button>

                            <span class="tb-sep"></span>
                            {{-- Link --}}
                            <div class="relative">
                                <button type="button" class="tb-btn" data-pop="pop-link" title="Insert link" aria-label="Insert link" aria-haspopup="true"><i data-lucide="link" class="w-4 h-4"></i></button>
                                <div id="pop-link" class="tb-pop hidden" style="min-width:16rem">
                                    <p class="tb-pop-title">Link</p>
                                    <input id="link-url" type="text" placeholder="https://example.com" class="w-full rounded-lg border border-stone-100 bg-stone-50 px-3 py-2 text-xs font-medium text-stone-900 outline-none focus:border-stone-900">
                                    <div class="mt-2 flex items-center justify-between gap-2">
                                        <button type="button" class="tb-chip" id="link-remove">Remove link</button>
                                        <button type="button" class="tb-chip tb-chip-strong" id="link-apply">Apply</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="tb-btn" data-cmd="insertHorizontalRule" title="Divider line" aria-label="Divider line"><i data-lucide="minus" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" id="tb-clear" title="Clear formatting" aria-label="Clear formatting"><i data-lucide="eraser" class="w-4 h-4"></i></button>

                            <span class="tb-sep"></span>
                            <button type="button" class="tb-btn" data-cmd="undo" title="Undo (Ctrl+Z)" aria-label="Undo"><i data-lucide="undo-2" class="w-4 h-4"></i></button>
                            <button type="button" class="tb-btn" data-cmd="redo" title="Redo (Ctrl+Y)" aria-label="Redo"><i data-lucide="redo-2" class="w-4 h-4"></i></button>
                        </div>

                        {{-- Quick clauses --}}
                        <div class="flex flex-wrap items-center gap-2 border-b border-stone-100 px-4 py-2.5">
                            <span class="text-[10px] font-black uppercase tracking-widest text-stone-300">Quick clauses</span>
                            <button type="button" class="tb-chip" data-clause="payment">+ Payment</button>
                            <button type="button" class="tb-chip" data-clause="revisions">+ Revisions</button>
                            <button type="button" class="tb-chip" data-clause="refunds">+ Refunds</button>
                            <button type="button" class="tb-chip" data-clause="rights">+ Usage rights</button>
                            <button type="button" class="tb-chip" data-clause="turnaround">+ Turnaround</button>
                        </div>

                        {{-- ===== Writing surface ===== --}}
                        <div id="tos-editor" class="rich-editor min-h-[22rem] max-h-[34rem] overflow-y-auto px-8 py-7 outline-none" contenteditable="true" spellcheck="true" role="textbox" aria-multiline="true" aria-label="Terms of service" data-placeholder="e.g. No refunds once work has started, personal use only, 2-week turnaround time...">{!! $initialTerms !!}</div>

                        <div class="flex items-center justify-between gap-4 border-t border-stone-100 px-6 py-3 text-[10px] font-black uppercase tracking-widest text-stone-300">
                            <span id="tos-count">0 words</span>
                            <span id="tos-limit" class="hidden text-rose-500">Too long - please shorten your terms</span>
                        </div>
                    </div>

                    <textarea id="terms_of_service" name="terms_of_service" class="hidden" tabindex="-1" aria-hidden="true"></textarea>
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
    <style>
        .tb-btn { display: inline-flex; align-items: center; justify-content: center; width: 2.1rem; height: 2.1rem; border-radius: .65rem; color: rgb(var(--s500)); transition: background .15s ease, color .15s ease; }
        .tb-btn:hover { background: rgb(var(--s100)); color: rgb(var(--s900)); }
        .tb-btn.is-on { background: rgb(var(--s900)); color: rgb(var(--on-strong)); }
        .tb-sep { width: 1px; height: 1.3rem; margin: 0 .35rem; background: var(--line-strong); }
        .tb-select { height: 2.1rem; max-width: 7rem; border-radius: .65rem; border: 1px solid rgb(var(--s100)); background: rgb(var(--surface)); padding: 0 .5rem; font-size: .72rem; font-weight: 700; color: rgb(var(--s600)); outline: none; cursor: pointer; }
        .tb-select:focus { border-color: rgb(var(--s900)); }
        .tb-pop { position: absolute; z-index: 40; top: calc(100% + .4rem); left: 0; min-width: 12rem; padding: .85rem; border-radius: 1rem; background: rgb(var(--surface)); border: 1px solid rgb(var(--s100)); box-shadow: var(--shadow-big); }
        .tb-pop-title { margin-bottom: .55rem; font-size: 10px; font-weight: 900; letter-spacing: .2em; text-transform: uppercase; color: rgb(var(--s300)); }
        .tb-swatches { display: grid; grid-template-columns: repeat(5, 1fr); gap: .45rem; }
        .tb-swatch { height: 1.7rem; border-radius: .55rem; border: 1px solid rgba(0,0,0,.12); cursor: pointer; transition: transform .12s ease; }
        .tb-swatch:hover { transform: scale(1.12); }
        .tb-chip { border-radius: .6rem; border: 1px solid rgb(var(--s100)); background: rgb(var(--surface)); padding: .3rem .7rem; font-size: 10px; font-weight: 800; letter-spacing: .06em; color: rgb(var(--s500)); transition: all .15s ease; }
        .tb-chip:hover { border-color: rgb(var(--s300)); color: rgb(var(--s900)); }
        .tb-chip-strong { background: rgb(var(--s900)); border-color: rgb(var(--s900)); color: rgb(var(--on-strong)); }
        .rich-editor:empty::before { content: attr(data-placeholder); color: rgb(var(--s300)); pointer-events: none; }
        .rich-editor { caret-color: var(--accent); }
    </style>
    <script>
        lucide.createIcons();

        (function () {
            var editor = document.getElementById('tos-editor');
            var field = document.getElementById('terms_of_service');
            var form = document.getElementById('tos-form');
            var counter = document.getElementById('tos-count');
            var limitMsg = document.getElementById('tos-limit');
            var MAX_HTML = 28000; // server accepts 30000; keep a margin
            var saved = null;

            try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}

            /* ---------- selection helpers ---------- */
            document.addEventListener('selectionchange', function () {
                var sel = window.getSelection();
                if (sel.rangeCount && editor.contains(sel.anchorNode)) {
                    saved = sel.getRangeAt(0).cloneRange();
                    updateState();
                }
            });
            function restore() {
                editor.focus();
                if (saved) {
                    var sel = window.getSelection();
                    sel.removeAllRanges();
                    sel.addRange(saved);
                }
            }
            function run(cmd, value, useCss) {
                restore();
                try { document.execCommand('styleWithCSS', false, !!useCss); } catch (e) {}
                document.execCommand(cmd, false, value === undefined ? null : value);
                afterEdit();
            }

            /* ---------- state / counters ---------- */
            function isBlank() {
                return editor.textContent.replace(/\u00a0/g, ' ').trim() === '' && !editor.querySelector('hr');
            }
            function afterEdit() {
                if (isBlank()) editor.innerHTML = ''; // lets the placeholder show again
                var words = (editor.innerText || '').trim().split(/\s+/).filter(Boolean).length;
                counter.textContent = words + (words === 1 ? ' word' : ' words');
                limitMsg.classList.toggle('hidden', editor.innerHTML.length <= MAX_HTML);
                updateState();
            }
            function updateState() {
                document.querySelectorAll('#tos-toolbar [data-cmd]').forEach(function (btn) {
                    var c = btn.getAttribute('data-cmd');
                    if (['bold', 'italic', 'underline', 'strikeThrough', 'insertUnorderedList', 'insertOrderedList',
                         'justifyLeft', 'justifyCenter', 'justifyRight', 'justifyFull'].indexOf(c) === -1) return;
                    var on = false;
                    try { on = document.queryCommandState(c); } catch (e) {}
                    btn.classList.toggle('is-on', on);
                });
            }

            /* ---------- plain buttons ---------- */
            document.querySelectorAll('#tos-toolbar [data-cmd]').forEach(function (btn) {
                btn.addEventListener('mousedown', function (e) { e.preventDefault(); }); // keep the text selection
                btn.addEventListener('click', function () {
                    run(btn.getAttribute('data-cmd'), null, btn.getAttribute('data-css') === '1');
                });
            });

            /* ---------- selects ---------- */
            document.getElementById('tb-block').addEventListener('change', function () {
                if (this.value) run('formatBlock', '<' + this.value + '>', false);
                this.value = '';
            });
            document.getElementById('tb-font').addEventListener('change', function () {
                if (this.value) run('fontName', this.value, true);
                this.value = '';
            });
            document.getElementById('tb-size').addEventListener('change', function () {
                if (this.value) run('fontSize', this.value, true);
                this.value = '';
            });

            /* ---------- popovers ---------- */
            function closePops(except) {
                document.querySelectorAll('.tb-pop').forEach(function (p) { if (p.id !== except) p.classList.add('hidden'); });
            }
            document.querySelectorAll('[data-pop]').forEach(function (btn) {
                btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var id = btn.getAttribute('data-pop');
                    var pop = document.getElementById(id);
                    var willOpen = pop.classList.contains('hidden');
                    closePops(willOpen ? id : null);
                    pop.classList.toggle('hidden', !willOpen);
                    if (willOpen && id === 'pop-link') {
                        var a = currentLink();
                        document.getElementById('link-url').value = a ? a.getAttribute('href') : '';
                        setTimeout(function () { document.getElementById('link-url').focus(); }, 0);
                    }
                });
            });
            document.addEventListener('click', function (e) { if (!e.target.closest('.tb-pop')) closePops(null); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePops(null); });
            document.querySelectorAll('.tb-pop').forEach(function (p) {
                p.addEventListener('mousedown', function (e) { if (e.target.tagName !== 'INPUT') e.preventDefault(); });
            });

            /* ---------- colours ---------- */
            // Mid-tone colours that stay readable on both the light and the dark theme
            var TEXT_COLORS = ['#e11d48', '#ea580c', '#d97706', '#16a34a', '#0d9488', '#2563eb', '#7c3aed', '#db2777', '#78716c', '#a8a29e'];
            var HILITES = ['rgba(250, 204, 21, 0.38)', 'rgba(251, 146, 60, 0.32)', 'rgba(244, 63, 94, 0.26)', 'rgba(34, 197, 94, 0.28)', 'rgba(59, 130, 246, 0.26)', 'rgba(168, 85, 247, 0.26)'];

            function buildSwatches(containerId, colors, onPick) {
                var box = document.getElementById(containerId);
                colors.forEach(function (c) {
                    var b = document.createElement('button');
                    b.type = 'button'; b.className = 'tb-swatch'; b.style.background = c; b.title = c;
                    b.setAttribute('aria-label', 'Colour ' + c);
                    b.addEventListener('click', function () { onPick(c); closePops(null); });
                    box.appendChild(b);
                });
            }
            function setTextColor(c) {
                run('foreColor', c, true);
                document.getElementById('tb-color-bar').style.background = c;
            }
            buildSwatches('color-swatches', TEXT_COLORS, setTextColor);
            buildSwatches('hilite-swatches', HILITES, function (c) { run('hiliteColor', c, true); });
            document.getElementById('color-custom').addEventListener('input', function () { setTextColor(this.value); });

            // Remove one inline CSS property from the spans touched by the selection (back to the theme default)
            function clearInlineStyle(prop) {
                restore();
                var sel = window.getSelection();
                if (!sel.rangeCount) return;
                var range = sel.getRangeAt(0);
                editor.querySelectorAll('span[style], font').forEach(function (el) {
                    if (!range.intersectsNode(el)) return;
                    if (el.tagName === 'FONT') { el.removeAttribute(prop === 'color' ? 'color' : 'bgcolor'); }
                    el.style && el.style.removeProperty(prop);
                    if (el.tagName === 'SPAN' && !el.getAttribute('style')) {
                        while (el.firstChild) el.parentNode.insertBefore(el.firstChild, el);
                        el.remove();
                    }
                });
                afterEdit();
            }
            document.getElementById('color-reset').addEventListener('click', function () {
                clearInlineStyle('color'); closePops(null);
                document.getElementById('tb-color-bar').style.background = '';
            });
            document.getElementById('hilite-reset').addEventListener('click', function () {
                clearInlineStyle('background-color'); closePops(null);
            });

            /* ---------- links ---------- */
            function currentLink() {
                var sel = window.getSelection();
                var node = saved ? saved.commonAncestorContainer : (sel.anchorNode || null);
                while (node && node !== editor) {
                    if (node.nodeType === 1 && node.tagName === 'A') return node;
                    node = node.parentNode;
                }
                return null;
            }
            function normaliseUrl(u) {
                u = (u || '').trim();
                if (!u) return '';
                if (/^(https?:\/\/|mailto:|tel:)/i.test(u)) return u;
                if (/^[a-z][a-z0-9+.-]*:/i.test(u)) return ''; // javascript:, data: ... are refused
                if (u.indexOf('@') > -1 && u.indexOf('/') === -1) return 'mailto:' + u;
                return 'https://' + u;
            }
            document.getElementById('link-apply').addEventListener('click', function () {
                var raw = document.getElementById('link-url').value;
                var url = normaliseUrl(raw);
                if (!url) { document.getElementById('link-url').focus(); return; }
                restore();
                if (saved && saved.collapsed && !currentLink()) {
                    var label = raw.trim().replace(/</g, '&lt;');
                    run('insertHTML', '<a href="' + url.replace(/"/g, '&quot;') + '">' + label + '</a>', false);
                } else {
                    run('createLink', url, false);
                }
                closePops(null);
            });
            document.getElementById('link-url').addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); document.getElementById('link-apply').click(); }
            });
            document.getElementById('link-remove').addEventListener('click', function () {
                run('unlink', null, false); closePops(null);
            });

            /* ---------- clear formatting ---------- */
            var clearBtn = document.getElementById('tb-clear');
            clearBtn.addEventListener('mousedown', function (e) { e.preventDefault(); });
            clearBtn.addEventListener('click', function () {
                restore();
                document.execCommand('removeFormat', false, null);
                document.execCommand('unlink', false, null);
                document.execCommand('formatBlock', false, '<p>');
                afterEdit();
            });

            /* ---------- quick clauses ---------- */
            var CLAUSES = {
                payment: '<h3>Payment</h3><ul><li>Full payment is required before work begins.</li><li>Accepted methods: [bank transfer / e-wallet].</li><li>Work is scheduled only after payment is confirmed.</li></ul>',
                revisions: '<h3>Revisions</h3><ul><li>Up to [2] minor revisions are included.</li><li>Major changes after the sketch is approved may cost extra.</li></ul>',
                refunds: '<h3>Refunds</h3><ul><li>Full refund if I decline or cannot finish your order.</li><li>No refund once the final artwork has started.</li></ul>',
                rights: '<h3>Usage rights</h3><ul><li>Personal use only unless a commercial licence is agreed in writing.</li><li>I may show the finished work in my portfolio and on social media.</li><li>Please credit me when you share it.</li></ul>',
                turnaround: '<h3>Turnaround time</h3><p>Expect delivery within [2 weeks] after payment. I will keep you updated with work-in-progress previews.</p>'
            };
            document.querySelectorAll('[data-clause]').forEach(function (btn) {
                btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
                btn.addEventListener('click', function () {
                    editor.focus();
                    if (!saved || !editor.contains(saved.startContainer)) {
                        // no caret yet: append at the end
                        var r = document.createRange(); r.selectNodeContents(editor); r.collapse(false); saved = r;
                    }
                    run('insertHTML', CLAUSES[btn.getAttribute('data-clause')], false);
                });
            });

            /* ---------- paste as plain text (keeps the page clean and safe) ---------- */
            editor.addEventListener('paste', function (e) {
                e.preventDefault();
                var text = (e.clipboardData || window.clipboardData).getData('text/plain');
                document.execCommand('insertText', false, text);
            });
            editor.addEventListener('input', afterEdit);
            editor.addEventListener('keyup', updateState);

            /* ---------- submit ---------- */
            form.addEventListener('submit', function (e) {
                afterEdit();
                if (editor.innerHTML.length > MAX_HTML) {
                    e.preventDefault();
                    limitMsg.classList.remove('hidden');
                    editor.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                field.value = isBlank() ? '' : editor.innerHTML;
            });

            afterEdit();
        })();
    </script>
</body>
</html>

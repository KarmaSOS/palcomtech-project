<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Commission | AMAU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #fdfcfb; }
        .glass-nav { background: rgba(253, 252, 251, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(231, 229, 228, 0.5); }
        .form-card { background: white; border: 1px solid rgba(231, 229, 228, 0.6); box-shadow: 0 4px 20px -2px rgba(28, 25, 23, 0.03); }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#fdfcfb] text-stone-800 antialiased">
<nav class="sticky top-0 z-50 glass-nav p-4">
    <div class="max-w-4xl mx-auto flex justify-between items-center">
        <a href="/" class="text-2xl font-black tracking-tighter text-stone-900 group">
            AMAU<span class="text-stone-300 group-hover:text-stone-900 transition-colors">.</span>
        </a>
        <div class="flex items-center gap-3">
            <a href="/profile/{{ auth()->id() }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                <i data-lucide="user" class="w-4 h-4"></i> Profile
            </a>
        </div>
    </div>
</nav>
<main class="max-w-3xl mx-auto mt-8 px-4 pb-12">
    <div class="form-card rounded-[2.5rem] p-8 md:p-10">

        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between mb-10">
            <div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-300 mb-2">Order Request</p>
                <h1 class="text-4xl font-black text-stone-900 tracking-tight leading-tight">Request Service</h1>
            </div>
            <div class="rounded-2xl border border-stone-100 bg-stone-50/50 px-4 py-3 text-xs font-bold text-stone-500">
                Client: <span class="text-stone-900 font-black tracking-tight">{{ auth()->user()->name }}</span>
            </div>
        </div>
        <div class="grid gap-8">
            <div class="rounded-[2rem] border border-stone-100 bg-stone-50/50 p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-white shadow-sm flex items-center justify-center font-black text-stone-400 border border-stone-100">
                        {{ strtoupper(substr($commission->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">Creator</p>
                        <p class="text-lg font-bold text-stone-900">{{ $commission->user->name }}</p>
                    </div>
                </div>
                <div class="space-y-6">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-widest text-stone-400 mb-1">Package Selected</p>
                        <h2 class="text-2xl font-black text-stone-900 tracking-tight">{{ $commission->title }}</h2>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="rounded-2xl bg-white p-4 text-center shadow-sm border border-stone-100">
                            <p class="text-[8px] font-black text-stone-300 uppercase tracking-widest">Rate</p>
                            <p class="mt-1 font-black text-stone-900 text-xs sm:text-sm">Rp {{ number_format($commission->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-4 text-center shadow-sm border border-stone-100">
                            <p class="text-[8px] font-black text-stone-300 uppercase tracking-widest">Waitlist</p>
                            <p class="mt-1 font-black text-stone-900 text-xs sm:text-sm">{{ $commission->slots - $commission->slots_taken }} slots</p>
                        </div>
                        <div class="rounded-2xl bg-white p-4 flex items-center justify-center shadow-sm border border-stone-100">
                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-emerald-500 text-white">Open</span>
                        </div>
                    </div>
                    @if(count($commission->imageUrls))
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach($commission->imageUrls as $imageUrl)
                                <div class="overflow-hidden rounded-2xl border border-stone-100 shadow-sm cursor-zoom-in group relative" onclick="zoomImage('{{ $imageUrl }}')">
                                    <img src="{{ $imageUrl }}" class="w-full h-48 object-cover transition duration-500 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                        <i data-lucide="maximize-2" class="w-6 h-6"></i>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            <form method="POST" action="/commission/{{ $commission->id }}/request" enctype="multipart/form-data" class="space-y-8">
                @csrf
                <div class="space-y-3">
                    <label class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Project Description</label>
                    <textarea name="description" rows="5" required
                        class="w-full rounded-2xl border border-stone-100 bg-stone-50/50 px-6 py-5 text-sm font-medium text-stone-900 focus:bg-white focus:ring-4 focus:ring-stone-900/5 outline-none transition-all resize-none"
                        placeholder="What should the creator make?">{{ old('description') }}</textarea>
                </div>
                <div class="space-y-3">
                    <label class="ml-1 text-[10px] font-black uppercase tracking-widest text-stone-400">Reference Media (Optional)</label>
                    <div class="rounded-2xl border border-stone-100 bg-stone-50/50 p-6 space-y-4">
                        <input type="file" name="reference_images[]" id="ref-input" accept="image/*" multiple
                            class="block w-full text-xs text-stone-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-stone-900 file:text-white hover:file:bg-black cursor-pointer" />

                        <div id="ref-preview-grid" class="grid grid-cols-3 sm:grid-cols-4 gap-3 hidden">
                            </div>
                    </div>
                </div>
                <input type="hidden" name="accepted_tos" id="accepted_tos" value="0">
                <div class="rounded-[2rem] border border-stone-100 bg-stone-50/50 p-8 space-y-6">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-black text-stone-900 tracking-tight">Terms of Service</p>
                            <p class="text-xs text-stone-500 font-medium mt-1">Indicator indicates if you have reviewed terms.</p>
                        </div>
                        <button type="button" onclick="openTOSModal()" class="inline-flex items-center gap-2 rounded-2xl bg-white border border-stone-100 px-5 py-3 text-xs font-black uppercase tracking-widest text-stone-600 hover:bg-stone-50 transition shadow-sm">
                            <i data-lucide="file-text" class="w-4 h-4"></i> View TOS
                        </button>
                    </div>
                    <div class="flex items-center gap-3 px-1">
                        <div id="tos-marker" class="h-2.5 w-2.5 rounded-full bg-stone-200 transition-all duration-500"></div>
                        <p id="tos-status" class="text-[10px] font-black uppercase tracking-widest text-stone-300">Awaiting Acceptance</p>
                    </div>
                </div>
                <button id="send-button" type="submit" disabled
                    class="w-full rounded-2xl bg-stone-900 px-6 py-5 text-xs font-black uppercase tracking-widest text-white opacity-40 transition-all shadow-xl shadow-stone-200">
                    Submit Request
                </button>
            </form>
        </div>
    </div>
</main>
<div id="zoom-modal" class="hidden fixed inset-0 z-[200] flex items-center justify-center p-6 bg-stone-950/95 backdrop-blur-md" onclick="this.classList.add('hidden')">
    <img id="zoomed-img" src="" class="max-w-full max-h-full rounded-xl shadow-2xl">
    <button class="absolute top-6 right-6 text-white/50 hover:text-white"><i data-lucide="x" class="w-8 h-8"></i></button>
</div>
<div id="tos-modal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
    <div class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm transition-opacity" onclick="closeTOSModal()"></div>
    <div class="flex min-h-full items-center justify-center p-6">
        <div class="relative w-full max-w-2xl rounded-[3rem] bg-white shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-stone-50 px-8 py-6 bg-stone-50/30">
                <h2 class="text-xl font-black text-stone-900 tracking-tight">Terms of Service</h2>
                <button onclick="closeTOSModal()" class="text-stone-300 hover:text-stone-900"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <div class="p-10 text-sm text-stone-600 leading-relaxed font-medium max-h-[60vh] overflow-y-auto modal-scroll whitespace-pre-wrap">{{ $commission->user->terms_of_service ?: "The artist has not specified custom terms. By ordering, you agree to typical community standards." }}</div>
            <div class="flex items-center justify-between gap-4 border-t border-stone-50 px-8 py-6 bg-stone-50/30">
                <button onclick="closeTOSModal()" class="text-xs font-black uppercase tracking-widest text-stone-400">Close</button>
                <button onclick="acceptTOS()" class="rounded-2xl bg-stone-900 px-8 py-4 text-xs font-black uppercase tracking-widest text-white hover:bg-black transition shadow-lg shadow-stone-100">I Agree</button>
            </div>
        </div>
    </div>
</div>
<script>
    lucide.createIcons();
    // Reference Image Preview Logic
    document.getElementById('ref-input').addEventListener('change', function(e) {
        const grid = document.getElementById('ref-preview-grid');
        grid.innerHTML = "";
        if (this.files.length > 0) {
            grid.classList.remove('hidden');
            Array.from(this.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = "aspect-square rounded-xl border border-stone-200 overflow-hidden bg-white shadow-sm";
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    grid.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        } else {
            grid.classList.add('hidden');
        }
    });
    // Zoom Image Logic
    function zoomImage(url) {
        const modal = document.getElementById('zoom-modal');
        const img = document.getElementById('zoomed-img');
        img.src = url;
        modal.classList.remove('hidden');
    }
    // Modal Controls
    function openTOSModal() { document.getElementById('tos-modal').classList.remove('hidden'); }
    function closeTOSModal() { document.getElementById('tos-modal').classList.add('hidden'); }
    function acceptTOS() {
        document.getElementById('accepted_tos').value = '1';
        const statusText = document.getElementById('tos-status');
        const marker = document.getElementById('tos-marker');
        const sendBtn = document.getElementById('send-button');

        statusText.textContent = 'Agreement Signed';
        statusText.classList.replace('text-stone-300', 'text-emerald-600');
        marker.classList.replace('bg-stone-200', 'bg-emerald-500');
        marker.classList.add('ring-4', 'ring-emerald-100');

        sendBtn.disabled = false;
        sendBtn.classList.remove('opacity-40');
        sendBtn.classList.add('hover:bg-black', 'hover:-translate-y-0.5');

        closeTOSModal();
    }
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMAU | Feed</title>
    @include('partials.head')
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>

        /* Heart Animation */
        .heart-pop { animation: heart-pop 0.4s cubic-bezier(0.17, 0.89, 0.32, 1.49); }
        @keyframes heart-pop {
            0% { transform: scale(1); }
            50% { transform: scale(1.5); }
            100% { transform: scale(1); }
        }

        /* Ensure the heart stays red when liked */
        .liked i { color: #f43f5e !important; fill: #f43f5e !important; }
    </style>
</head>
<body class="text-stone-800 antialiased">
<nav class="sticky top-0 z-50 glass-nav p-4">
    <div class="max-w-4xl mx-auto flex justify-between items-center">
        <a href="/" class="text-2xl font-black tracking-tighter text-stone-900 group">
            AMAU<span class="text-orange-400 group-hover:text-orange-500 transition-colors">.</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="/profile" class="inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                <i data-lucide="user" class="w-4 h-4"></i> Profile
            </a>
            <a href="/commission/inbox" class="relative inline-flex items-center gap-2 rounded-xl bg-stone-100/50 px-4 py-2 text-xs font-bold text-stone-600 hover:bg-stone-100 transition">
                <i data-lucide="inbox" class="w-4 h-4"></i> Inbox
                @include('partials.inbox-badge')
            </a>
            @include('partials.theme-toggle')
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="p-2 rounded-xl text-stone-400 hover:text-red-500 transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</nav>
<main class="max-w-xl mx-auto mt-8 px-4 pb-12">
    @if(session('post_ok'))
        <div id="post-ok" class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 p-4 text-xs font-bold text-emerald-600 animate-in">
            <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
            <span>Posted!@if(!is_null(session('post_ok')['percent'] ?? null)) AI check passed &middot; highest score {{ session('post_ok')['percent'] }}%.@endif</span>
        </div>
    @endif
    @if(session('ai_error'))
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-amber-100 bg-amber-50 p-4 text-xs font-bold text-amber-600 animate-in">
            <i data-lucide="wifi-off" class="w-4 h-4 shrink-0 mt-0.5"></i>
            <div>
                <p>{{ session('ai_error')['message'] }}</p>
                @if(!empty(session('ai_error')['detail']))
                    <p class="mt-2 font-mono text-[10px] font-medium opacity-80 break-words">{{ session('ai_error')['detail'] }}</p>
                @endif
            </div>
        </div>
    @endif

    <div class="feed-card rounded-[2.5rem] p-6 mb-10">
        <form id="post-form" action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex gap-4">
                @if(auth()->user() && auth()->user()->profile_picture)
                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" class="w-12 h-12 rounded-2xl object-cover ring-2 ring-stone-50">
                @else
                    <div class="w-12 h-12 rounded-2xl bg-stone-100 flex items-center justify-center text-stone-400 font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                @endif
                <textarea name="caption" rows="2" placeholder="Share something amazing..." class="w-full text-base border-none focus:ring-0 resize-none placeholder-stone-300 bg-transparent mt-2 font-medium">{{ old('caption') }}</textarea>
            </div>
            <div id="preview" class="grid grid-cols-2 gap-2 mt-4"></div>
            <div class="mt-4 pt-4 border-t border-stone-50 flex items-center justify-between">
                <label class="flex items-center gap-2 text-stone-400 hover:text-stone-600 cursor-pointer p-2 rounded-xl hover:bg-stone-50 transition">
                    <i data-lucide="image" class="w-5 h-5"></i>
                    <span class="text-xs font-bold uppercase tracking-wider">Media</span>
                    <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden">
                </label>
                <button id="post-submit" type="submit" class="inline-flex items-center gap-2 bg-stone-900 hover:bg-black text-white px-8 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-lg shadow-stone-200 transition transform hover:-translate-y-0.5 disabled:opacity-70 disabled:cursor-wait disabled:hover:translate-y-0"><span id="post-submit-label">Post</span></button>
            </div>
            <p id="ai-checking" class="hidden mt-4 items-center gap-2 text-[10px] font-black uppercase tracking-widest text-stone-400">
                <span class="inline-block h-3 w-3 animate-spin rounded-full border-2 border-stone-300 border-t-orange-400"></span>
                Checking your images for AI generation&hellip;
            </p>
        </form>
    </div>
    <div class="space-y-12">
        @forelse($posts as $post)
            @php $isLiked = auth()->check() && $post->likes->where('user_id', auth()->id())->count() > 0; @endphp
            <article class="feed-card rounded-[2.5rem] overflow-hidden transition-all hover:border-stone-300">
                <div class="p-5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        @if($post->user->profile_picture)
                            <img src="{{ asset('storage/' . $post->user->profile_picture) }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <div class="w-10 h-10 rounded-full bg-stone-50 border border-stone-100 flex items-center justify-center text-stone-400 font-bold text-xs">
                                {{ strtoupper(substr($post->user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <a href="{{ url('/profile/' . $post->user->id) }}" class="block text-sm font-bold text-stone-900 hover:text-stone-600 transition">{{ $post->user->name }}</a>
                            <p class="text-[10px] font-bold text-stone-300 uppercase tracking-widest">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->id() === $post->user_id))
                        <button type="button" class="post-more-button text-stone-400 hover:text-stone-700 transition-colors" data-post-id="{{ $post->id }}" data-post-caption="{{ $post->caption ?? 'Untitled Piece' }}">
                            <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                        </button>
                    @endif
                </div>
                @if($post->caption)
                    <div class="px-6 pb-4 text-[15px] text-stone-600 font-medium">{{ $post->caption }}</div>
                @endif
                @if($post->images->count() > 0)
                    <div class="px-2 pb-2">
                        <div class="relative overflow-hidden rounded-[2rem] {{ $post->images->count() > 1 ? 'grid grid-cols-2 gap-1' : '' }}">
                            @foreach($post->images->take(4) as $image)
                                <a href="{{ route('post.show', $post->id) }}" class="block overflow-hidden bg-stone-50">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full {{ $post->images->count()==1 ? 'max-h-[600px]' : 'h-64' }} object-cover hover:scale-105 transition duration-700">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="p-4 flex items-center gap-5 border-t border-stone-50">
                    <button class="like-button flex items-center gap-2 transition-all group {{ $isLiked ? 'liked' : 'text-stone-400' }}" data-post-id="{{ $post->id }}">
                        <i data-lucide="heart" class="w-5 h-5 transition-transform group-hover:scale-110"></i>
                        <span class="like-count text-[11px] font-black tracking-widest leading-none">{{ $post->likes->count() }}</span>
                    </button>

                    <button class="comment-toggle text-stone-400 flex items-center gap-2 hover:text-stone-700 transition-colors" data-post-id="{{ $post->id }}">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                        <span class="text-[11px] font-black tracking-widest leading-none uppercase">Comment</span>
                    </button>
                    <button class="share-button text-stone-400 flex items-center gap-2 hover:text-stone-700 ml-auto transition-colors" data-post-url="{{ route('post.show', $post->id) }}">
                        <i data-lucide="share" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="px-6 pb-6 hidden comment-box" id="comment-box-{{ $post->id }}">
                    <div class="comment-list space-y-3 mb-4 max-h-60 overflow-y-auto" id="comments-{{ $post->id }}"></div>
                    <div class="flex gap-2 p-1.5 bg-stone-50 rounded-2xl border border-stone-100">
                        <input type="text" placeholder="Write a comment..." class="comment-input w-full bg-transparent border-none px-3 py-1 text-sm focus:ring-0 placeholder-stone-300" data-post-id="{{ $post->id }}">
                        <button class="comment-submit px-4 py-1.5 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-black transition-colors" data-post-id="{{ $post->id }}">Send</button>
                    </div>
                </div>
            </article>
        @empty
            <div class="text-center py-32 opacity-40">
                <i data-lucide="sparkles" class="w-12 h-12 mx-auto mb-4"></i>
                <p class="text-sm font-bold uppercase tracking-widest">Feed is empty</p>
            </div>
        @endforelse
    </div>
</main>
<div id="delete-confirm-modal" class="hidden fixed inset-0 z-[200] flex items-center justify-center p-6">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-sm rounded-[2rem] bg-surface border border-stone-200 shadow-2xl overflow-hidden">
        <div class="px-8 py-6 border-b border-stone-100">
            <h2 class="text-xl font-black text-stone-900">Delete Post</h2>
            <p class="mt-2 text-sm text-stone-500">Are you sure you want to delete this post?</p>
        </div>
        <div class="p-8 space-y-5">
            <p id="delete-confirm-caption" class="text-sm text-stone-600"></p>
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteConfirm()" class="flex-1 rounded-2xl border border-stone-200 bg-surface px-4 py-3 text-sm font-bold text-stone-600 hover:bg-stone-50 transition">Cancel</button>
                <button type="button" onclick="confirmDeletePost()" class="flex-1 rounded-2xl bg-rose-600 px-4 py-3 text-sm font-bold text-white hover:bg-rose-700 transition">Delete</button>
            </div>
        </div>
    </div>
</div>
<form id="delete-post-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
<div id="share-menu" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-[100] p-6">
    <div class="bg-surface rounded-[2.5rem] shadow-2xl p-8 w-full max-w-sm space-y-6 animate-in zoom-in-95">
        <h3 class="font-black text-stone-900 text-xl text-center tracking-tight">Share Post</h3>
        <div class="space-y-2">
            <button id="copy-link" class="w-full text-left p-4 rounded-2xl hover:bg-stone-50 flex items-center gap-4 transition-all group">
                <div class="p-2 bg-stone-100 rounded-lg group-hover:bg-surface transition-colors">
                    <i data-lucide="link-2" class="w-5 h-5 text-stone-500"></i>
                </div>
                <span class="text-sm font-bold text-stone-600">Copy Link</span>
            </button>
            <a id="whatsapp-share" target="_blank" class="block p-4 rounded-2xl hover:bg-green-50 flex items-center gap-4 transition-all group">
                <div class="p-2 bg-green-100 rounded-lg group-hover:bg-surface transition-colors">
                    <i data-lucide="send" class="w-5 h-5 text-green-600"></i>
                </div>
                <span class="text-sm font-bold text-stone-600">Share to WhatsApp</span>
            </a>
        </div>
        <button id="close-share" class="w-full text-xs font-black uppercase tracking-widest text-stone-300 hover:text-stone-900 transition-colors pt-2">Cancel</button>
    </div>
</div>
@if(session('ai_rejected'))
    @php $ai = session('ai_rejected'); @endphp
    <div id="ai-modal" class="fixed inset-0 z-[120] flex items-center justify-center p-4" role="alertdialog" aria-modal="true" aria-labelledby="ai-modal-title">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeAiModal()"></div>
        <div class="relative w-full max-w-md rounded-[2.5rem] bg-surface p-8 shadow-2xl modal-pop">
            <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-500">
                <i data-lucide="shield-alert" class="w-7 h-7"></i>
            </div>
            <h2 id="ai-modal-title" class="text-center text-2xl font-black tracking-tight text-stone-900">You can&rsquo;t upload AI images</h2>
            <p class="mt-2 text-center text-sm font-medium leading-relaxed text-stone-500">
                AMAU is a home for human-made art. Your post was <strong class="text-stone-800">not published</strong> because {{ count($ai['images']) === 1 ? 'this image looks' : 'these images look' }} AI-generated:
            </p>
            <ul class="mt-6 space-y-3">
                @foreach($ai['images'] as $img)
                    <li class="rounded-2xl border border-rose-100 bg-rose-50/60 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <p class="min-w-0 truncate text-xs font-bold text-stone-700">Image {{ $img['position'] }} &middot; {{ $img['name'] }}</p>
                            <p class="shrink-0 text-sm font-black text-rose-500">{{ $img['percent'] }}%</p>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-rose-100">
                            <div class="h-full rounded-full bg-rose-500" style="width: {{ (int) $img['percent'] }}%"></div>
                        </div>
                        <p class="mt-1.5 text-[10px] font-black uppercase tracking-widest text-rose-400">likelihood of AI generation</p>
                    </li>
                @endforeach
            </ul>
            <p class="mt-5 text-center text-[11px] font-medium leading-relaxed text-stone-400">
                Images scoring {{ $ai['threshold'] }}% or higher are blocked. Detection is an estimate, not proof &mdash; if you made this yourself, try uploading your original file.
            </p>
            <button type="button" onclick="closeAiModal()" class="mt-6 w-full rounded-2xl bg-stone-900 px-5 py-3.5 text-xs font-black uppercase tracking-widest text-white transition hover:bg-black">Got it</button>
        </div>
    </div>
@endif
<script>
    // AJAX Like Logic
    document.querySelectorAll('.like-button').forEach(button => {
        button.addEventListener('click', async function() {
            const postId = this.dataset.postId;
            const heartIcon = this.querySelector('i');

            try {
                const response = await fetch(`/posts/${postId}/like`, {
                    method: "POST",
                    headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}", "Accept": "application/json" }
                });
                const data = await response.json();

                this.querySelector('.like-count').textContent = data.count;
                if (data.status === 'liked') {
                    this.classList.add('liked');
                    this.classList.remove('text-stone-400');
                    heartIcon.classList.add('heart-pop');
                    heartIcon.setAttribute('fill', '#f43f5e');
                    heartIcon.style.color = '#f43f5e';
                } else {
                    this.classList.remove('liked');
                    this.classList.add('text-stone-400');
                    heartIcon.classList.remove('heart-pop');
                    heartIcon.setAttribute('fill', 'none');
                    heartIcon.style.color = '';
                }
                setTimeout(() => heartIcon.classList.remove('heart-pop'), 400);
            } catch (e) { console.error("Like failed", e); }
        });
    });
    // Share Menu Logic (RESTORED)
    const shareMenu = document.getElementById("share-menu");
    const copyLinkBtn = document.getElementById("copy-link");
    let currentPostURL = "";
    document.querySelectorAll(".share-button").forEach(button => {
        button.addEventListener("click", function(){
            currentPostURL = this.dataset.postUrl;
            shareMenu.classList.remove("hidden");
            document.getElementById("whatsapp-share").href = `https://wa.me/?text=${encodeURIComponent(currentPostURL)}`;
        });
    });
    copyLinkBtn.addEventListener("click", async () => {
        await navigator.clipboard.writeText(currentPostURL);
        copyLinkBtn.innerHTML = '<div class="p-2 bg-green-100 rounded-lg"><i data-lucide="check" class="w-5 h-5 text-green-600"></i></div><span class="text-sm font-bold text-stone-600">Copied!</span>';
        lucide.createIcons();
        setTimeout(() => {
            copyLinkBtn.innerHTML = '<div class="p-2 bg-stone-100 rounded-lg group-hover:bg-surface transition-colors"><i data-lucide="link-2" class="w-5 h-5 text-stone-500"></i></div><span class="text-sm font-bold text-stone-600">Copy Link</span>';
            lucide.createIcons();
        }, 1500);
    });
    document.getElementById("close-share").addEventListener("click", () => shareMenu.classList.add("hidden"));
    const deleteConfirmModal = document.getElementById('delete-confirm-modal');
    const deleteConfirmCaption = document.getElementById('delete-confirm-caption');
    const deletePostForm = document.getElementById('delete-post-form');
    let pendingDeletePostAction = null;
    document.querySelectorAll('.post-more-button').forEach(button => {
        button.addEventListener('click', () => {
            const postId = button.dataset.postId;
            const caption = button.dataset.postCaption || 'This post';
            pendingDeletePostAction = `/post/${postId}`;
            deletePostForm.action = pendingDeletePostAction;
            deleteConfirmCaption.textContent = caption;
            deleteConfirmModal.classList.remove('hidden');
        });
    });
    function closeDeleteConfirm() {
        pendingDeletePostAction = null;
        deleteConfirmModal.classList.add('hidden');
    }
    function confirmDeletePost() {
        if (!pendingDeletePostAction) {
            closeDeleteConfirm();
            return;
        }
        deletePostForm.submit();
    }
    // Image Preview
    document.getElementById('imageInput').addEventListener('change', function(event){
        const preview = document.getElementById('preview');
        preview.innerHTML = "";
        const files = event.target.files;
        for(let i=0; i<files.length; i++){
            const reader = new FileReader();
            reader.onload = function(e){
                const img = document.createElement("img");
                img.src = e.target.result;
                img.className = "w-full h-48 object-cover rounded-2xl border border-stone-100";
                preview.appendChild(img);
            };
            reader.readAsDataURL(files[i]);
        }
    });
    // Toggle Comment Box
    document.querySelectorAll('.comment-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const postId = button.dataset.postId;
            document.getElementById(`comment-box-${postId}`).classList.toggle("hidden");
        });
    });
    // Icons Initialization
    lucide.createIcons();

    // Set initial state for liked hearts
    document.querySelectorAll('.like-button.liked i').forEach(icon => {
        icon.setAttribute('fill', '#f43f5e');
        icon.style.color = '#f43f5e';
    });
    // ---- Post button: show that the AI check is running ----
    (function () {
        const form = document.getElementById('post-form');
        if (!form) return;
        const btn = document.getElementById('post-submit');
        const label = document.getElementById('post-submit-label');
        const note = document.getElementById('ai-checking');
        function resetPostButton() {
            btn.disabled = false;
            label.textContent = 'Post';
            note.classList.add('hidden'); note.classList.remove('flex');
        }
        form.addEventListener('submit', function () {
            const input = document.getElementById('imageInput');
            if (!input.files || input.files.length === 0) return; // server validation will explain
            btn.disabled = true;
            label.textContent = 'Checking\u2026';
            note.classList.remove('hidden'); note.classList.add('flex');
        });
        // Coming back with the browser's Back button must not leave the button stuck
        window.addEventListener('pageshow', resetPostButton);
    })();
    // ---- "No AI images" pop-up ----
    function closeAiModal() {
        const m = document.getElementById('ai-modal');
        if (m) m.remove();
    }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAiModal(); });
</script>
</body>
</html>

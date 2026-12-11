<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Post | AMAU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fdfcfb;
        }
        .main-card {
            background: white;
            border: 1px solid rgba(231, 229, 228, 0.6);
            box-shadow: 0 25px 50px -12px rgba(28, 25, 23, 0.1);
        }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e7e5e4; border-radius: 10px; }

        /* Heart Animation */
        .heart-pop { animation: heart-pop 0.4s cubic-bezier(0.17, 0.89, 0.32, 1.49); }
        @keyframes heart-pop {
            0% { transform: scale(1); }
            50% { transform: scale(1.4); }
            100% { transform: scale(1); }
        }
        .liked i { color: #f43f5e !important; fill: #f43f5e !important; }
    </style>
</head>
<body class="antialiased text-stone-800">
<div class="min-h-screen flex items-center justify-center p-4 md:p-8">
    <a href="javascript:history.back()" class="fixed top-6 left-6 z-50 bg-white/90 backdrop-blur-md p-3 rounded-2xl shadow-sm border border-stone-100 hover:bg-stone-50 transition-all group">
        <i data-lucide="arrow-left" class="w-5 h-5 text-stone-600 group-hover:-translate-x-1 transition-transform"></i>
    </a>
    <div class="max-w-6xl w-full main-card rounded-[3rem] overflow-hidden flex flex-col md:flex-row min-h-[85vh] max-h-[95vh]">
        <div class="w-full md:w-2/3 bg-stone-900 flex items-center justify-center relative group overflow-hidden">
            <div x-data="{ active: 0, total: {{ $post->images->count() }} }" class="w-full h-full flex items-center justify-center">

                @foreach($post->images as $index => $image)
                    <div x-show="active === {{ $index }}"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="w-full h-full flex items-center justify-center p-4">
                        <img src="{{ asset('storage/' . $image->image_path) }}" class="max-w-full max-h-full object-contain shadow-2xl rounded-lg">
                    </div>
                @endforeach
                @if($post->images->count() > 1)
                    <button @click="active = active === 0 ? total - 1 : active - 1"
                            class="absolute left-6 p-4 bg-white/10 hover:bg-white/20 backdrop-blur-xl rounded-full text-white transition-all opacity-0 group-hover:opacity-100 border border-white/10">
                        <i data-lucide="chevron-left" class="w-6 h-6"></i>
                    </button>
                    <button @click="active = active === total - 1 ? 0 : active + 1"
                            class="absolute right-6 p-4 bg-white/10 hover:bg-white/20 backdrop-blur-xl rounded-full text-white transition-all opacity-0 group-hover:opacity-100 border border-white/10">
                        <i data-lucide="chevron-right" class="w-6 h-6"></i>
                    </button>
                    <div class="absolute bottom-8 flex gap-2.5">
                        @foreach($post->images as $index => $image)
                            <div @click="active = {{ $index }}"
                                 :class="active === {{ $index }} ? 'bg-white w-8' : 'bg-white/30 w-2.5 hover:bg-white/50'"
                                 class="h-2 rounded-full cursor-pointer transition-all duration-300"></div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <div class="w-full md:w-1/3 flex flex-col bg-white">

            <div class="p-6 border-b border-stone-50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    @if($post->user->profile_picture)
                        <img src="{{ asset('storage/' . $post->user->profile_picture) }}" class="w-11 h-11 rounded-full object-cover ring-2 ring-stone-50">
                    @else
                        <div class="w-11 h-11 rounded-full bg-stone-100 flex items-center justify-center text-stone-400 font-bold text-xs">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <a href="{{ url('/profile/' . $post->user->id) }}" class="font-bold text-stone-900 hover:text-stone-600 transition tracking-tight">
                            {{ $post->user->name }}
                        </a>
                        <p class="text-[10px] text-stone-300 font-bold uppercase tracking-widest">
                            {{ $post->created_at->format('M d, Y') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="p-8 flex-grow overflow-y-auto custom-scrollbar space-y-8">
                @if($post->caption)
                    <p class="text-stone-600 leading-relaxed text-[15px] font-medium">
                        {{ $post->caption }}
                    </p>
                @endif
                <div class="space-y-4">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-300">Comments</p>
                    <div id="comments-{{ $post->id }}" class="space-y-4">
                        @foreach($post->comments as $comment)
                            <div class="flex gap-3 items-start group">
                                @if(optional($comment->user)->profile_picture)
                                    <img src="{{ asset('storage/' . $comment->user->profile_picture) }}" class="h-8 w-8 rounded-full object-cover">
                                @else
                                    <div class="h-8 w-8 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center text-[10px] font-bold">{{ strtoupper(substr(optional($comment->user)->name ?? 'U', 0, 1)) }}</div>
                                @endif
                                <div class="flex-1">
                                    <p class="text-xs font-bold text-stone-900">{{ optional($comment->user)->name ?? 'User' }}</p>
                                    <p class="text-xs text-stone-500 mt-0.5 leading-relaxed">{{ $comment->comment }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="p-6 bg-stone-50/50 border-t border-stone-100 space-y-4">

                <div class="flex justify-between items-center px-1">
                    <div class="flex gap-6">
                        @php $isLiked = auth()->check() && $post->likes->where('user_id', auth()->id())->count() > 0; @endphp

                        <button class="like-button flex items-center gap-2 group transition-all {{ $isLiked ? 'liked' : 'text-stone-400' }}" data-post-id="{{ $post->id }}">
                            <i data-lucide="heart" class="w-5 h-5 {{ $isLiked ? 'fill-current' : '' }}"></i>
                            <span class="like-count text-xs font-black tracking-widest">{{ $post->likes->count() }}</span>
                        </button>
                        <button class="comment-toggle flex items-center gap-2 text-stone-400 hover:text-stone-700 transition-colors">
                            <i data-lucide="message-circle" class="w-5 h-5"></i>
                            <span class="text-xs font-black tracking-widest uppercase">Comment</span>
                        </button>
                    </div>
                    <button class="share-button text-stone-400 hover:text-stone-900 transition-colors" data-post-url="{{ url('/post/' . $post->id) }}">
                        <i data-lucide="share" class="w-5 h-5"></i>
                    </button>
                    @if(auth()->check() && auth()->user()->isAdmin())
                    <button type="button" onclick="openShowDeleteConfirm()" class="inline-flex items-center justify-center rounded-full p-2 text-stone-400 hover:text-stone-700 transition-colors" aria-label="More options">
                        <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                    </button>
                    @endif
                </div>
                <div class="flex gap-2 p-1.5 bg-white rounded-2xl border border-stone-100 shadow-sm">
                    <input type="text" placeholder="Write a comment..."
                        class="comment-input w-full border-none px-3 py-1.5 text-sm focus:ring-0 placeholder-stone-300"
                        data-post-id="{{ $post->id }}">
                    <button class="comment-submit px-4 py-1.5 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-black transition-colors"
                        data-post-id="{{ $post->id }}">Send</button>
                </div>
            </div>
        </div>
    </div>
</div>
@if(auth()->check() && auth()->user()->isAdmin())
<form id="admin-delete-post-form" method="POST" action="/post/{{ $post->id }}" class="hidden">
    @csrf
    @method('DELETE')
    <input type="hidden" name="return_url" value="{{ url('/') }}">
</form>
<div id="show-delete-confirm-modal" class="hidden fixed inset-0 z-[200] flex items-center justify-center p-6">
    <div class="absolute inset-0 bg-stone-950/50 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-sm rounded-[2rem] bg-white border border-stone-200 shadow-2xl overflow-hidden">
        <div class="px-8 py-6 border-b border-stone-100">
            <h2 class="text-xl font-black text-stone-900">Delete Post</h2>
            <p class="mt-2 text-sm text-stone-500">Are you sure you want to delete this post?</p>
        </div>
        <div class="p-8 space-y-5">
            <div class="rounded-3xl bg-stone-50 p-4 text-sm text-stone-600">
                <p class="font-semibold text-stone-900">Post</p>
                <p class="mt-2 text-sm text-stone-500">{{ $post->caption ?? 'Untitled Piece' }}</p>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeShowDeleteConfirm()" class="flex-1 rounded-2xl border border-stone-200 bg-white px-4 py-3 text-sm font-bold text-stone-600 hover:bg-stone-50 transition">Cancel</button>
                <button type="button" onclick="confirmShowDelete()" class="flex-1 rounded-2xl bg-rose-600 px-4 py-3 text-sm font-bold text-white hover:bg-rose-700 transition">Delete</button>
            </div>
        </div>
    </div>
</div>
@endif
<div id="share-menu" class="hidden fixed inset-0 bg-stone-900/40 backdrop-blur-sm flex items-center justify-center z-[100] p-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl p-8 w-full max-w-sm space-y-6">
        <h3 class="font-black text-stone-900 text-xl text-center tracking-tight">Share Post</h3>
        <div class="space-y-2">
            <button id="copy-link" class="w-full text-left p-4 rounded-2xl hover:bg-stone-50 flex items-center gap-4 transition-all group">
                <div class="p-2 bg-stone-100 rounded-lg group-hover:bg-white transition-colors">
                    <i data-lucide="link-2" class="w-5 h-5 text-stone-500"></i>
                </div>
                <span class="text-sm font-bold text-stone-600">Copy Link</span>
            </button>
            <a id="whatsapp-share" target="_blank" class="block p-4 rounded-2xl hover:bg-green-50 flex items-center gap-4 transition-all group">
                <div class="p-2 bg-green-100 rounded-lg group-hover:bg-white transition-colors">
                    <i data-lucide="send" class="w-5 h-5 text-green-600"></i>
                </div>
                <span class="text-sm font-bold text-stone-600">WhatsApp</span>
            </a>
        </div>
        <button id="close-share" class="w-full text-xs font-black uppercase tracking-widest text-stone-300 hover:text-stone-900 transition-colors pt-2">Cancel</button>
    </div>
</div>
<script>
    // AJAX Like Button
    document.querySelectorAll('.like-button').forEach(button => {
        button.addEventListener('click', async function(){
            const postId = this.dataset.postId;
            const heartIcon = this.querySelector('i');
            try {
                const response = await fetch(`/posts/${postId}/like`, {
                    method:"POST",
                    headers:{"X-CSRF-TOKEN":"{{ csrf_token() }}", "Accept":"application/json"}
                });
                const data = await response.json();
                this.querySelector('.like-count').textContent = data.count;
                if (data.status === 'liked') {
                    this.classList.add('liked');
                    heartIcon.classList.add('heart-pop');
                    heartIcon.setAttribute('fill', '#f43f5e');
                    heartIcon.style.color = '#f43f5e';
                } else {
                    this.classList.remove('liked');
                    heartIcon.setAttribute('fill', 'none');
                    heartIcon.style.color = '';
                }
                setTimeout(() => heartIcon.classList.remove('heart-pop'), 400);
            } catch (e) { console.error("Like failed", e); }
        });
    });
    // AJAX Comment
    document.querySelectorAll('.comment-submit').forEach(button => {
        button.addEventListener('click', async function(){
            const postId = this.dataset.postId;
            const input = document.querySelector(`.comment-input[data-post-id="${postId}"]`);
            if(!input.value) return;
            const response = await fetch(`/posts/${postId}/comment`, {
                method:"POST",
                headers:{"Content-Type":"application/json", "X-CSRF-TOKEN":"{{ csrf_token() }}", "Accept":"application/json"},
                body:JSON.stringify({ comment: input.value })
            });
            const data = await response.json();
            const list = document.getElementById(`comments-${postId}`);
            const row = document.createElement("div");
            row.className = "flex gap-3 items-start";
            row.innerHTML = `
                <div class="h-8 w-8 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center text-[10px] font-bold">${(data.user_name || 'U').charAt(0)}</div>
                <div><p class="text-xs font-bold text-stone-900">${data.user_name || 'User'}</p><p class="text-xs text-stone-500 mt-0.5">${data.comment}</p></div>
            `;
            list.appendChild(row);
            input.value = "";
        });
    });
    // Share logic
    const shareMenu = document.getElementById("share-menu");
    let currentPostURL = "";
    document.querySelectorAll(".share-button").forEach(b => {
        b.addEventListener("click", () => {
            currentPostURL = b.dataset.postUrl;
            shareMenu.classList.remove("hidden");
            document.getElementById("whatsapp-share").href = `https://wa.me/?text=${encodeURIComponent(currentPostURL)}`;
        });
    });
    document.getElementById("copy-link").addEventListener("click", async () => {
        await navigator.clipboard.writeText(currentPostURL);
        document.getElementById("copy-link").innerHTML = `<div class="p-2 bg-green-100 rounded-lg"><i data-lucide="check" class="w-5 h-5 text-green-600"></i></div><span class="text-sm font-bold text-stone-600">Copied!</span>`;
        lucide.createIcons();
    });
    document.getElementById("close-share").addEventListener("click", () => shareMenu.classList.add("hidden"));
    function openShowDeleteConfirm() {
        const modal = document.getElementById('show-delete-confirm-modal');
        if (modal) modal.classList.remove('hidden');
    }
    function closeShowDeleteConfirm() {
        const modal = document.getElementById('show-delete-confirm-modal');
        if (modal) modal.classList.add('hidden');
    }
    function confirmShowDelete() {
        const form = document.getElementById('admin-delete-post-form');
        if (form) form.submit();
    }
    lucide.createIcons();
    // Initial Like state
    document.querySelectorAll('.like-button.liked i').forEach(icon => {
        icon.setAttribute('fill', '#f43f5e');
        icon.style.color = '#f43f5e';
    });
</script>
</body>
</html>

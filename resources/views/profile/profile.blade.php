<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} | Profile</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.head')
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        [x-cloak] { display: none !important; }
        .modal-scroll::-webkit-scrollbar { width: 4px; }
        .modal-scroll::-webkit-scrollbar-track { background: transparent; }
        .modal-scroll::-webkit-scrollbar-thumb { background: var(--line-strong); border-radius: 10px; }
    </style>
</head>
<body class="antialiased">
<nav class="sticky top-0 z-50 glass-nav p-4">
    <div class="max-w-[1400px] mx-auto flex justify-between items-center px-4">
        <a href="/" class="text-2xl font-black tracking-tighter text-stone-900 group">
            AMAU<span class="text-stone-400 group-hover:text-stone-600 transition-colors">.</span>
        </a>
        <div class="flex items-center gap-6 text-sm font-bold text-stone-500">
            <a href="/" class="hover:text-stone-900 transition flex items-center gap-2">
                <i data-lucide="compass" class="w-4 h-4"></i> Explore
            </a>
            @include('partials.theme-toggle')
            @auth
            <div class="w-9 h-9 rounded-full bg-stone-100 border border-stone-200 overflow-hidden shadow-sm">
                @if(auth()->user()->profile_picture)
                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" class="w-full h-full object-cover">
                @endif
            </div>
            @endauth
        </div>
    </div>
</nav>
<div class="max-w-[1400px] mx-auto px-6 lg:px-12 mt-12 mb-20">
    <div class="flex flex-col lg:flex-row gap-16">

        <aside class="w-full lg:w-[320px] flex-shrink-0">
            <div class="sticky top-28 space-y-8 text-center lg:text-left">

                <div class="relative inline-block group">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" class="w-44 h-44 rounded-[3rem] object-cover ring-8 ring-surface shadow-2xl border border-stone-100 transition-transform duration-700 group-hover:scale-105 mx-auto lg:mx-0">
                    @else
                        <div class="w-44 h-44 rounded-[3rem] bg-stone-100 flex items-center justify-center text-5xl font-black text-stone-300 shadow-xl shadow-stone-100 border border-stone-100 mx-auto lg:mx-0">
                            {{ strtoupper(substr($user->name,0,1)) }}
                        </div>
                    @endif
                </div>
                <div class="space-y-4">
                    <div class="space-y-1">
                        <h1 class="text-3xl font-black text-stone-900 tracking-tight leading-tight">{{ $user->name }}</h1>
                        <p class="text-stone-400 text-sm font-bold tracking-tight">
                            {{ $user->username ? '@' . strtolower($user->username) : '@' . strtolower(str_replace(' ', '', $user->name)) }}
                        </p>
                    </div>
                    @if($user->bio)
                        <p class="text-[14px] text-stone-500 leading-relaxed font-medium">
                            {{ $user->bio }}
                        </p>
                    @endif
                    <div class="grid grid-cols-2 gap-4 py-6 border-y border-stone-100">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-stone-300">Works</p>
                            <p class="text-xl font-black text-stone-800">{{ $user->posts->count() }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-stone-300">Services</p>
                            <p class="text-xl font-black text-stone-800">{{ $user->commissions->count() }}</p>
                        </div>
                    </div>
                    <div class="space-y-3 pt-2">
                        @if($user->wa_number)
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $user->wa_number) }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-stone-100 text-stone-600 px-5 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-stone-200 transition-all border border-stone-200/50">
                                <i data-lucide="message-circle" class="w-4 h-4"></i> Contact
                            </a>
                        @endif
                        @if(auth()->check() && auth()->id() === $user->id)
                            <a href="{{ route('profile.edit', $user->id) }}" class="w-full flex items-center justify-center gap-2 bg-stone-900 text-white px-5 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-black transition-all shadow-xl shadow-stone-200">
                                <i data-lucide="settings" class="w-4 h-4"></i> Edit Profile
                            </a>
                        @endif
                        @if(auth()->check() && auth()->user()->isAdmin() && auth()->id() !== $user->id)
                            <button type="button" onclick="openDeleteModalGlobal('/profile/{{ $user->id }}', {{ json_encode($user->name) }}, 'Delete Account')" class="w-full flex items-center justify-center gap-2 bg-rose-600 text-white px-5 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-rose-700 transition-all shadow-xl shadow-rose-200">
                                <i data-lucide="trash-2" class="w-4 h-4"></i> Delete Account
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </aside>
        <main class="flex-1" x-data="{ activeTab: 'gallery', adminMenuOpen: false, deleteModal: false, deleteAction: null, deleteCaption: null, deleteLabel: 'Delete', openDeleteModal(action, caption, label = 'Delete') { this.adminMenuOpen = false; this.deleteAction = action; this.deleteCaption = caption; this.deleteLabel = label; this.deleteModal = true; }, closeDeleteModal() { this.deleteModal = false; this.deleteAction = null; this.deleteCaption = null; this.deleteLabel = 'Delete'; } }">
            @if(session('success'))
                <div class="mb-8 rounded-2xl bg-emerald-50 border border-emerald-100 p-5 text-xs font-bold text-emerald-600 animate-in slide-in-from-top-2">
                    {{ session('success') }}
                </div>
            @endif
            <div class="flex gap-10 border-b border-stone-100 mb-10">
                <button @click="activeTab='gallery'" :class="activeTab==='gallery' ? 'text-stone-900 border-b-2 border-stone-900' : 'text-stone-400'" class="pb-5 font-black text-[11px] uppercase tracking-[0.3em] transition-all">Gallery</button>
                <button @click="activeTab='commission'" :class="activeTab==='commission' ? 'text-stone-900 border-b-2 border-stone-900' : 'text-stone-400'" class="pb-5 font-black text-[11px] uppercase tracking-[0.3em] transition-all">Commissions</button>
            </div>
            <div x-show="activeTab==='gallery'" class="animate-in fade-in duration-500">
                @if($user->posts->isEmpty())
                    <div class="py-32 text-center bg-surface rounded-[3rem] border border-stone-100 shadow-sm">
                        <i data-lucide="image" class="w-12 h-12 text-stone-100 mx-auto mb-4"></i>
                        <p class="text-stone-400 font-bold uppercase text-[10px] tracking-widest">No pieces found</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($user->posts->sortByDesc('created_at') as $post)
                            @foreach($post->images as $image)
                                <div class="relative group">
                                    <a href="{{ route('post.show',$post->id) }}" class="block">
                                        <div class="aspect-square overflow-hidden rounded-[2.5rem] bg-stone-100 border border-stone-100 shadow-sm transition-all duration-500 group-hover:shadow-xl group-hover:-translate-y-2">
                                            <img src="{{ asset('storage/'.$image->image_path) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                                        </div>
                                    </a>
                                    <div class="mt-5 flex justify-between items-start px-2">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-bold text-stone-900 text-sm truncate">{{ $post->caption ?? 'Untitled Piece' }}</h4>
                                            <p class="text-[9px] text-stone-300 uppercase font-black tracking-[0.2em] mt-1">{{ $post->created_at->diffForHumans() }}</p>
                                        </div>
                                        @if(auth()->check() && (auth()->id() === $post->user_id || auth()->user()->isAdmin()))
                                        <div class="relative ml-2" x-data="{ open: false }">
                                            <button @click="open = !open" @click.away="open = false" class="p-1 rounded-xl hover:bg-stone-100 text-stone-300 hover:text-stone-900 transition-colors">
                                                <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                                            </button>
                                            <div x-show="open" x-cloak class="absolute right-0 mt-2 w-36 bg-surface border border-stone-100 rounded-2xl shadow-2xl z-20 overflow-hidden py-1">
                                                @if(auth()->id() === $post->user_id)
                                                <button onclick="openEditModal({{ $post->id }}, `{{ $post->caption }}`, `{{ asset('storage/'.$image->image_path) }}`)" class="w-full flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-stone-600 hover:bg-stone-50 transition-colors">
                                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit
                                                </button>
                                                @endif
                                                <button type="button" @click="openDeleteModal('/post/{{ $post->id }}', {{ json_encode($post->caption ?? 'Untitled Piece') }}, 'Delete Post')" class="w-full flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-rose-500 hover:bg-rose-50 transition-colors border-t border-stone-50">
                                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Delete
                                                </button>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                @endif
            </div>
            <div x-show="activeTab==='commission'" class="animate-in fade-in duration-500">
                <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-10 px-2">
                    <div>
                        <h2 class="text-3xl font-black text-stone-900 tracking-tight">Services</h2>
                        <p class="text-xs text-stone-400 font-medium mt-1">Available slots and pricing</p>
                    </div>
                    @if(auth()->check() && auth()->id() === $user->id)
                        <div class="flex flex-wrap gap-3">
                            <a href="/commission/inbox" class="relative inline-flex items-center gap-2 rounded-2xl border border-stone-100 bg-surface px-5 py-2.5 text-xs font-black uppercase tracking-widest text-stone-500 hover:bg-stone-50 transition-all">
                                <i data-lucide="mail" class="w-4 h-4"></i> Inbox
                                @include('partials.inbox-badge')
                            </a>
                            <button onclick="openAddCommissionModal()" class="inline-flex items-center gap-2 bg-stone-900 hover:bg-black text-white px-5 py-2.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-stone-200 transition-all">
                                <i data-lucide="plus" class="w-4 h-4"></i> Add New
                            </button>
                        </div>
                    @endif
                </div>
                @if($user->commissions->isEmpty())
                    <div class="py-24 text-center bg-surface rounded-[3rem] border border-stone-100 shadow-sm px-6">
                        <i data-lucide="briefcase" class="w-12 h-12 text-stone-100 mx-auto mb-4"></i>
                        <p class="text-stone-400 font-bold uppercase text-[10px] tracking-widest leading-loose">No active services. <br> Commissions are currently closed.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($user->commissions as $commission)
                            <div class="profile-card rounded-[2.5rem] overflow-hidden hover:border-stone-300 transition-all group cursor-pointer shadow-sm hover:shadow-md"
                                 onclick="openCommissionDetailsModal({{ $commission->id }})">

                                @if(count($commission->imageUrls))
                                    <div class="w-full h-56 bg-stone-100 overflow-hidden relative">
                                        <img src="{{ $commission->imageUrls[0] }}" class="w-full h-full object-cover transition duration-1000 group-hover:scale-105">
                                        <div class="absolute top-4 right-4 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm {{ $commission->status === 'open' ? 'bg-emerald-500 text-white' : 'bg-stone-900 text-white' }}">
                                            {{ $commission->status }}
                                        </div>
                                    </div>
                                @endif
                                <div class="p-8">
                                    <div class="mb-6">
                                        <h3 class="font-black text-xl text-stone-900 tracking-tight">{{ $commission->title }}</h3>
                                        <p class="text-stone-800 font-black text-lg mt-1">Rp {{ number_format($commission->price,0,',','.') }}</p>
                                    </div>
                                    @if($commission->status === 'open')
                                        <div class="grid grid-cols-3 gap-4 p-4 bg-stone-50 rounded-2xl mb-6 text-center border border-stone-100">
                                            <div>
                                                <p class="text-[8px] font-black uppercase text-stone-300 tracking-widest">Slots</p>
                                                <p class="text-sm font-black text-stone-900 mt-0.5">{{ $commission->slots_taken }}/{{ $commission->slots }}</p>
                                            </div>
                                            <div class="border-x border-stone-200">
                                                <p class="text-[8px] font-black uppercase text-stone-300 tracking-widest">Status</p>
                                                <p class="text-[10px] font-black text-emerald-600 mt-1 uppercase">Active</p>
                                            </div>
                                            <div>
                                                <p class="text-[8px] font-black uppercase text-stone-300 tracking-widest">Left</p>
                                                <p class="text-sm font-black text-stone-900 mt-0.5">{{ $commission->slots - $commission->slots_taken }}</p>
                                            </div>
                                        </div>
                                    @endif
                                    @if(auth()->check() && auth()->id() !== $user->id && $commission->status === 'open' && $commission->slots_taken < $commission->slots)
                                        <button type="button" class="w-full rounded-2xl bg-stone-900 text-white px-5 py-3.5 text-xs font-black uppercase tracking-widest hover:bg-black transition shadow-lg shadow-stone-100">
                                            Request Commission
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div x-show="deleteModal" x-cloak x-transition.opacity class="fixed inset-0 z-[150] flex items-center justify-center px-4 py-6">
                <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
                <div class="relative w-full max-w-md rounded-[2rem] bg-surface border border-stone-200 shadow-2xl overflow-hidden">
                    <div class="px-8 py-6 border-b border-stone-100">
                        <h2 class="text-xl font-black text-stone-900" x-text="deleteLabel === 'Delete Account' ? 'Delete Account' : 'Confirm Delete'"></h2>
                        <p class="mt-2 text-sm text-stone-500" x-text="deleteLabel === 'Delete Account' ? 'This will permanently delete the selected user account.' : 'This action will remove the selected post from your gallery.'"></p>
                    </div>
                    <div class="p-8 space-y-6">
                        <div class="rounded-3xl bg-stone-50 p-4 text-sm text-stone-600">
                            <p class="font-semibold text-stone-900">Item to delete</p>
                            <p class="mt-2 text-sm text-stone-500 truncate" x-text="deleteCaption"></p>
                        </div>
                        <form :action="deleteAction" method="POST" class="space-y-4">
                            @csrf
                            @method('DELETE')
                            <div class="flex gap-3">
                                <button type="button" @click="closeDeleteModal()" class="flex-1 rounded-2xl border border-stone-200 bg-surface px-4 py-3 text-sm font-bold text-stone-600 hover:bg-stone-50 transition">Cancel</button>
                                <button type="submit" x-text="deleteLabel" class="flex-1 rounded-2xl bg-rose-600 px-4 py-3 text-sm font-bold text-white hover:bg-rose-700 transition"></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div id="service-delete-confirm" class="hidden fixed inset-0 z-[210] flex items-center justify-center px-4 py-6">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
                <div class="relative w-full max-w-md rounded-[2rem] bg-surface border border-stone-200 shadow-2xl overflow-hidden">
                    <div class="px-8 py-6 border-b border-stone-100">
                        <h2 class="text-xl font-black text-stone-900">Delete Service</h2>
                        <p class="mt-2 text-sm text-stone-500">Confirm deletion of this commission service.</p>
                    </div>
                    <div class="p-8 space-y-6">
                        <div class="rounded-3xl bg-stone-50 p-4 text-sm text-stone-600">
                            <p class="font-semibold text-stone-900">Service</p>
                            <p id="service-delete-caption" class="mt-2 text-sm text-stone-500 truncate"></p>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" onclick="hideServiceDeleteConfirm()" class="flex-1 rounded-2xl border border-stone-200 bg-surface px-4 py-3 text-sm font-bold text-stone-600 hover:bg-stone-50 transition">Cancel</button>
                            <button type="button" onclick="confirmServiceDelete()" class="flex-1 rounded-2xl bg-rose-600 px-4 py-3 text-sm font-bold text-white hover:bg-rose-700 transition">Delete Service</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<div id="edit-modal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity"></div>
    <div class="flex min-h-full items-center justify-center p-6">
        <div class="relative bg-surface rounded-[3rem] shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-10 py-8 border-b border-stone-50 flex justify-between items-center bg-stone-50/30">
                <h2 class="text-xl font-black text-stone-900 tracking-tight">Edit Post</h2>
                <button onclick="closeEditModal()" class="text-stone-300 hover:text-stone-900 transition-colors"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            <form id="edit-form" method="POST" class="p-10 space-y-8">
                @csrf @method('PUT')
                <div class="w-full aspect-square rounded-[2rem] bg-stone-50 overflow-hidden border border-stone-100 shadow-inner">
                    <img id="edit-preview-img" src="" class="w-full h-full object-cover">
                </div>
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-stone-400 ml-1">Caption</label>
                    <textarea name="caption" id="edit-caption" rows="4" required class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-6 py-4 text-sm font-medium focus:bg-surface focus:ring-4 focus:ring-stone-900/5 focus:border-stone-900 outline-none transition-all resize-none"></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeEditModal()" class="flex-1 px-6 py-4 rounded-2xl text-xs font-black uppercase tracking-widest text-stone-400 hover:text-stone-900 transition-all">Cancel</button>
                    <button type="submit" class="flex-1 bg-stone-900 hover:bg-black text-white px-6 py-4 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-stone-100 transition-all">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="add-commission-modal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-md transition-opacity"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-surface rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-10 py-8 border-b border-stone-50 flex justify-between items-center bg-stone-50/30">
                <div>
                    <h2 class="text-2xl font-black text-stone-900 tracking-tight">New Commission</h2>
                    <p class="text-xs text-stone-400 font-medium">Define your service details</p>
                </div>
                <button onclick="closeAddCommissionModal()" class="bg-surface p-2 rounded-full shadow-sm text-stone-400 hover:text-stone-600 transition-all"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form method="POST" action="/commission" class="p-10 space-y-6 modal-scroll max-h-[75vh] overflow-y-auto" enctype="multipart/form-data">
                @csrf
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Service Cover</label>
                    <input type="file" name="images[]" id="comm-image-input" accept="image/*" multiple class="hidden" onchange="previewCommissionImage(this, 'add')">
                    <label for="comm-image-input" id="add-comm-preview-container" class="relative flex flex-col items-center justify-center w-full h-56 bg-stone-50 border-2 border-dashed border-stone-100 rounded-[2rem] cursor-pointer hover:bg-stone-100 transition-all overflow-hidden">
                        <div id="add-comm-placeholder" class="flex flex-col items-center">
                            <i data-lucide="image-plus" class="w-10 h-10 text-stone-200 mb-2"></i>
                            <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">Click to upload</p>
                        </div>
                        <img id="add-comm-preview-img" src="" class="hidden w-full h-full object-cover">
                    </label>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Service Title</label>
                    <input type="text" name="title" required class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-stone-900/5 outline-none transition-all" placeholder="e.g. Full Body Illustration">
                </div>
                <div class="space-y-2" x-data="{ price: '' }">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Price (Rp)</label>
                    <div class="relative">
                        <input type="number" name="price" x-model="price" required class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none" placeholder="0">
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-stone-400 bg-stone-100 px-2 py-1 rounded-md" x-show="price">
                            Rp <span x-text="new Intl.NumberFormat('id-ID').format(price)"></span>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Total Slots</label>
                        <input type="number" name="slots" min="1" value="1" class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Status</label>
                        <select name="status" class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none">
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-medium outline-none resize-none transition-all" placeholder="Details..."></textarea>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeAddCommissionModal()" class="flex-1 px-6 py-4 rounded-2xl text-xs font-black uppercase tracking-widest text-stone-400 transition-all">Cancel</button>
                    <button type="submit" class="flex-1 bg-stone-900 hover:bg-black text-white px-6 py-4 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-stone-100 transition-all">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="edit-commission-modal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-md transition-opacity"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative bg-surface rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden animate-in zoom-in-95 duration-300">
            <div class="px-10 py-8 border-b border-stone-50 flex justify-between items-center bg-stone-50/30">
                <div>
                    <h2 class="text-2xl font-black text-stone-900 tracking-tight">Edit Commission</h2>
                    <p class="text-xs text-stone-400 font-medium">Update your service details</p>
                </div>
                <button onclick="closeEditCommissionModal()" class="bg-surface p-2 rounded-full shadow-sm text-gray-400 hover:text-stone-600 transition-all">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form id="edit-commission-form" method="POST" class="p-10 space-y-6 modal-scroll max-h-[75vh] overflow-y-auto" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Service Cover</label>
                    <div class="relative group">
                        <input type="file" name="images[]" id="edit-comm-image-input" accept="image/*" multiple class="hidden" onchange="previewCommissionImage(this, 'edit')">
                        <label for="edit-comm-image-input" id="edit-comm-preview-container" class="relative flex flex-col items-center justify-center w-full h-56 bg-stone-50 border-2 border-dashed border-stone-100 rounded-[2rem] cursor-pointer hover:bg-stone-100 transition-all overflow-hidden group">
                            <div id="edit-comm-placeholder" class="flex flex-col items-center">
                                <i data-lucide="image-plus" class="w-10 h-10 text-stone-200 mb-2"></i>
                                <p class="text-[10px] font-black text-stone-300 uppercase tracking-widest">Click to change cover</p>
                            </div>
                            <img id="edit-comm-preview-img" src="" class="hidden w-full h-full object-cover">
                            <div id="edit-comm-overlay" class="hidden absolute inset-0 bg-black/40 items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <p class="text-white text-xs font-bold uppercase tracking-widest">Change Image</p>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Service Title</label>
                    <input type="text" name="title" id="edit-commission-title" required class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none" placeholder="e.g. Full Body">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Price (Rupiah)</label>
                    <input type="number" name="price" id="edit-commission-price" required class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none" placeholder="0">
                </div>
                <div class="grid grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Total Slots</label>
                        <input type="number" name="slots" id="edit-commission-slots" min="1" class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Status</label>
                        <select name="status" id="edit-commission-status" class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none cursor-pointer">
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-stone-400 ml-1">Description</label>
                    <textarea name="description" id="edit-commission-description" rows="3" class="w-full bg-stone-50 border border-stone-100 rounded-2xl px-5 py-4 text-sm font-medium outline-none resize-none" placeholder="Included items..."></textarea>
                </div>
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeEditCommissionModal()" class="flex-1 px-6 py-4 rounded-2xl text-xs font-black uppercase tracking-widest text-stone-400 transition-all hover:text-stone-600">Cancel</button>
                    <button type="submit" class="flex-1 bg-stone-900 hover:bg-black text-white px-6 py-4 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-stone-100 transition-all">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="commission-details-modal" class="hidden fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="details-title">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeCommissionDetailsModal()"></div>
    <div class="relative flex min-h-full items-center justify-center p-4 pointer-events-none">
        <div id="details-shell" class="pointer-events-auto relative w-full max-w-4xl overflow-hidden rounded-[2.5rem] bg-surface shadow-2xl modal-pop">
            <button type="button" onclick="closeCommissionDetailsModal()" aria-label="Close" class="absolute right-5 top-5 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-surface/80 text-stone-400 shadow-sm backdrop-blur transition-colors hover:text-stone-900">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <div id="details-grid" class="grid md:grid-cols-[1.05fr_1fr]">

                {{-- LEFT: the written details --}}
                <div class="order-2 md:order-1 flex flex-col p-8 md:p-10 md:max-h-[85vh] md:overflow-y-auto modal-scroll">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-300 mb-3">Service details</p>
                    <h3 id="details-title" class="pr-10 text-3xl font-black leading-tight tracking-tight text-stone-900"></h3>
                    <p id="details-price" class="mt-3 text-2xl font-black text-stone-800"></p>
                    <div id="details-description-container" class="mt-6"></div>
                    <div class="mt-8 grid grid-cols-3 gap-3 border-t border-stone-50 pt-6">
                        <div class="rounded-2xl border border-stone-100 bg-stone-50/50 p-4 text-center">
                            <p class="mb-1 text-[8px] font-black uppercase text-stone-300">Slots</p>
                            <p class="text-sm font-black text-stone-900" id="details-slots"></p>
                        </div>
                        <div class="rounded-2xl border border-stone-100 bg-stone-50/50 p-4 text-center">
                            <p class="mb-1 text-[8px] font-black uppercase text-stone-300">Status</p>
                            <span id="details-status" class="inline-block rounded-lg px-2 py-0.5 text-[10px] font-black uppercase"></span>
                        </div>
                        <div class="rounded-2xl border border-stone-100 bg-stone-50/50 p-4 text-center">
                            <p class="mb-1 text-[8px] font-black uppercase text-stone-300">Free</p>
                            <p class="text-sm font-black text-stone-900" id="details-available"></p>
                        </div>
                    </div>
                    <div class="mt-auto pt-8">
                        @if(auth()->check() && auth()->id() === $user->id)
                            <div class="flex gap-4">
                                <button type="button" onclick="editCurrentCommission()" class="flex-1 rounded-2xl bg-stone-50 px-4 py-3 text-xs font-black uppercase tracking-widest text-stone-900 transition-all hover:bg-stone-100">Edit</button>
                                <button type="button" onclick="deleteCurrentCommission()" class="flex-1 rounded-2xl bg-rose-50 px-4 py-3 text-xs font-black uppercase tracking-widest text-rose-500 transition-all hover:bg-rose-100">Delete</button>
                            </div>
                        @else
                            <a id="details-request-btn" href="#" class="hidden w-full items-center justify-center rounded-2xl bg-stone-900 px-4 py-4 text-xs font-black uppercase tracking-widest text-white shadow-xl shadow-stone-100 transition-all hover:bg-black">Request Service</a>
                        @endif
                    </div>
                </div>

                {{-- RIGHT: the artwork --}}
                <div id="details-media" class="order-1 md:order-2 flex flex-col gap-3 border-b border-stone-100 bg-stone-50 p-4 md:border-b-0 md:border-l md:p-5">
                    <button type="button" onclick="openDetailsLightbox()" aria-label="View image larger" class="group relative block min-h-[16rem] flex-1 cursor-zoom-in overflow-hidden rounded-[1.75rem] bg-stone-100 md:min-h-[26rem]">
                        <img id="details-main-img" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                        <span class="absolute bottom-3 right-3 flex items-center gap-1.5 rounded-full bg-black/55 px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-white opacity-0 backdrop-blur transition group-hover:opacity-100">
                            <i data-lucide="maximize-2" class="w-3 h-3"></i> View
                        </span>
                    </button>
                    <div id="details-thumbs" class="hidden gap-2 overflow-x-auto pb-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@php
    $commissionData = $user->commissions->mapWithKeys(function ($c) {
        return [$c->id => [
            'id' => $c->id,
            'title' => $c->title,
            'description' => $c->description,
            'price' => (int) $c->price,
            'slots' => (int) $c->slots,
            'slots_taken' => (int) $c->slots_taken,
            'status' => $c->status,
            'images' => $c->imageUrls,
        ]];
    });
@endphp
<script>
    // Everything the commission pop-ups need, safely JSON-encoded (no HTML injection)
    const COMMISSIONS = @json($commissionData);
</script>
<script>
    lucide.createIcons();
    // IMAGE PREVIEW LOGIC
    function previewCommissionImage(input, mode) {
        const previewImg = document.getElementById(mode + '-comm-preview-img');
        const placeholder = document.getElementById(mode + '-comm-placeholder');
        const overlay = document.getElementById(mode + '-comm-overlay');
        const container = document.getElementById(mode + '-comm-preview-container');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                placeholder.classList.add('hidden');
                if(overlay) { overlay.classList.remove('hidden'); overlay.classList.add('flex'); }
                container.classList.remove('border-dashed');
                container.classList.add('border-solid', 'border-stone-200');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    // MODAL OPEN/CLOSE
    function openEditModal(id, caption, imgSrc) {
        document.getElementById('edit-modal').classList.remove('hidden');
        document.getElementById('edit-caption').value = caption;
        document.getElementById('edit-preview-img').src = imgSrc;
        document.getElementById('edit-form').action = "/post/" + id;
    }
    function closeEditModal() { document.getElementById('edit-modal').classList.add('hidden'); }
    function openAddCommissionModal() { document.getElementById('add-commission-modal').classList.remove('hidden'); }
    function closeAddCommissionModal() { document.getElementById('add-commission-modal').classList.add('hidden'); }
    function getPreviewImageUrl(imageData) {
        if (!imageData || imageData === 'undefined') return '';
        if (Array.isArray(imageData)) return imageData.length ? imageData[0] : '';
        return imageData;
    }
    function openEditCommissionModal(id) {
        const c = COMMISSIONS[id];
        if (!c) return;
        document.getElementById('edit-commission-modal').classList.remove('hidden');
        document.getElementById('edit-commission-title').value = c.title || '';
        document.getElementById('edit-commission-description').value = c.description || '';
        document.getElementById('edit-commission-price').value = c.price;
        document.getElementById('edit-commission-slots').value = c.slots;
        document.getElementById('edit-commission-status').value = c.status;
        document.getElementById('edit-commission-form').action = "/commission/" + id;

        const imgSrc = getPreviewImageUrl(c.images);
        const previewImg = document.getElementById('edit-comm-preview-img');
        const placeholder = document.getElementById('edit-comm-placeholder');
        const overlay = document.getElementById('edit-comm-overlay');
        const container = document.getElementById('edit-comm-preview-container');
        if (imgSrc && imgSrc.indexOf('/undefined') === -1) {
            previewImg.src = imgSrc;
            previewImg.classList.remove('hidden');
            placeholder.classList.add('hidden');
            if(overlay) { overlay.classList.remove('hidden'); overlay.classList.add('flex'); }
            container.classList.remove('border-dashed');
            container.classList.add('border-solid', 'border-stone-200');
        } else {
            previewImg.classList.add('hidden');
            placeholder.classList.remove('hidden');
            if(overlay) { overlay.classList.add('hidden'); overlay.classList.remove('flex'); }
            container.classList.add('border-dashed');
        }
    }
    function closeEditCommissionModal() { document.getElementById('edit-commission-modal').classList.add('hidden'); }
    let currentCommission = null;
    let currentImages = [];
    let currentImageIndex = 0;

    function setDetailsImage(i) {
        currentImageIndex = i;
        document.getElementById('details-main-img').src = currentImages[i];
        document.querySelectorAll('#details-thumbs button').forEach(function (b, n) {
            b.classList.toggle('ring-2', n === i);
            b.classList.toggle('ring-orange-400', n === i);
            b.classList.toggle('opacity-60', n !== i);
        });
    }
    function openDetailsLightbox() {
        if (currentImages.length) openLightbox(currentImages, currentImageIndex);
    }
    function openCommissionDetailsModal(id) {
        const c = COMMISSIONS[id];
        if (!c) return;
        currentCommission = c;

        document.getElementById('details-title').textContent = c.title;
        document.getElementById('details-price').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(c.price);
        document.getElementById('details-slots').textContent = c.slots_taken + '/' + c.slots;
        document.getElementById('details-available').textContent = Math.max(c.slots - c.slots_taken, 0);

        const statusEl = document.getElementById('details-status');
        statusEl.textContent = c.status;
        statusEl.className = 'inline-block text-[10px] font-black uppercase px-2 py-0.5 rounded-lg ' +
            (c.status === 'open' ? 'bg-emerald-500 text-white' : 'bg-stone-900 text-white');

        // Description: plain text only (never injected as HTML), line breaks preserved
        const descBox = document.getElementById('details-description-container');
        descBox.textContent = '';
        if (c.description && c.description.trim() !== '') {
            const label = document.createElement('p');
            label.className = 'text-[9px] font-black uppercase tracking-widest text-stone-300 mb-2';
            label.textContent = 'Description';
            const body = document.createElement('p');
            body.className = 'text-sm text-stone-600 leading-relaxed font-medium whitespace-pre-line';
            body.textContent = c.description;
            descBox.appendChild(label);
            descBox.appendChild(body);
        }

        // Images (right-hand side). No images => a single, narrower text column.
        currentImages = (Array.isArray(c.images) ? c.images : (c.images ? [c.images] : []))
            .filter(function (u) { return u && u !== 'undefined' && u.indexOf('/undefined') === -1; });
        const hasImages = currentImages.length > 0;
        document.getElementById('details-media').classList.toggle('hidden', !hasImages);
        document.getElementById('details-shell').classList.toggle('max-w-4xl', hasImages);
        document.getElementById('details-shell').classList.toggle('max-w-xl', !hasImages);
        document.getElementById('details-grid').classList.toggle('md:grid-cols-[1.05fr_1fr]', hasImages);

        const thumbs = document.getElementById('details-thumbs');
        thumbs.textContent = '';
        if (hasImages) {
            currentImages.forEach(function (url, i) {
                if (currentImages.length < 2) return;
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'h-16 w-16 shrink-0 overflow-hidden rounded-xl transition';
                b.setAttribute('aria-label', 'Show image ' + (i + 1));
                const im = document.createElement('img');
                im.src = url; im.alt = ''; im.className = 'h-full w-full object-cover';
                b.appendChild(im);
                b.addEventListener('click', function () { setDetailsImage(i); });
                thumbs.appendChild(b);
            });
            thumbs.classList.toggle('hidden', currentImages.length < 2);
            thumbs.classList.toggle('flex', currentImages.length >= 2);
            setDetailsImage(0);
        }

        // Visitors get a "Request Service" button (only while the service is open and has free slots)
        const requestBtn = document.getElementById('details-request-btn');
        if (requestBtn) {
            const canRequest = c.status === 'open' && (c.slots - c.slots_taken) > 0;
            requestBtn.href = '/commission/' + c.id + '/request';
            requestBtn.classList.toggle('hidden', !canRequest);
            requestBtn.classList.toggle('flex', canRequest);
        }

        document.getElementById('commission-details-modal').classList.remove('hidden');
        lucide.createIcons();
    }
    function closeCommissionDetailsModal() {
        document.getElementById('commission-details-modal').classList.add('hidden');
    }
    function editCurrentCommission() {
        if (!currentCommission) return;
        const id = currentCommission.id;
        closeCommissionDetailsModal();
        openEditCommissionModal(id);
    }
    function deleteCurrentCommission() {
        if (!currentCommission) return;
        const c = currentCommission;
        closeCommissionDetailsModal();
        showServiceDeleteConfirm('/commission/' + c.id, encodeURIComponent(c.title));
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeCommissionDetailsModal();
    });
    function openDeleteModalGlobal(action, caption, label = 'Delete') {
        const root = document.querySelector('main') || document.querySelector('[x-data]');
        const alpine = root && root.__x && root.__x.$data;
        if (alpine && typeof alpine.openDeleteModal === 'function') {
            alpine.openDeleteModal(action, caption, label);
        } else {
            showServiceDeleteConfirm(action, caption);
        }
    }
    let pendingServiceDeleteAction = null;
    function showServiceDeleteConfirm(action, caption) {
        pendingServiceDeleteAction = action;
        document.getElementById('service-delete-caption').textContent = caption ? decodeURIComponent(caption) : 'Unnamed service';
        document.getElementById('service-delete-confirm').classList.remove('hidden');
    }
    function hideServiceDeleteConfirm() {
        pendingServiceDeleteAction = null;
        document.getElementById('service-delete-confirm').classList.add('hidden');
    }
    function confirmServiceDelete() {
        if (!pendingServiceDeleteAction) {
            hideServiceDeleteConfirm();
            return;
        }
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = pendingServiceDeleteAction;
        const csrf = document.createElement('input');
        csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = document.querySelector('meta[name="csrf-token"]').content;
        const method = document.createElement('input');
        method.type = 'hidden'; method.name = '_method'; method.value = 'DELETE';
        form.appendChild(csrf);
        form.appendChild(method);
        document.body.appendChild(form);
        form.submit();
    }
    function deleteCommission(id) {
        openDeleteModalGlobal('/commission/' + id, 'This commission service');
    }
    document.addEventListener('DOMContentLoaded', () => {
        if(window.location.hash === '#commission') {
            const btn = document.querySelector('[x-data]');
            if(btn) btn.__x.$data.activeTab = 'commission';
        }
    });
</script>
@include('partials.lightbox')
</body>
</html>

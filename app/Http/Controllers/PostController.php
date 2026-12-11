<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\CommissionRequest;
class PostController extends Controller
{
    // Show homepage feed
    public function index()
    {
        $posts = Post::with(['user', 'images', 'likes'])->latest()->get();
        $rejectedRequestsCount = CommissionRequest::where('from_user_id', auth()->id())
            ->where('status', 'refused')
            ->where('is_read', false)
            ->count();
        return view('index', compact('posts', 'rejectedRequestsCount'));
    }
    // Store new post (max 4 images)
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'caption' => 'nullable|string'
        ]);
        $post = Post::create([
            'user_id' => auth()->id(),
            'caption' => $request->caption,
        ]);
        foreach ($request->file('images') as $image) {
            $path = $image->store('posts', 'public');
            $post->images()->create([
                'image_path' => $path,
            ]);
        }
        return redirect('/');
    }
        public function show($id)
    {
        $post = \App\Models\Post::with(['images', 'user'])
                    ->findOrFail($id);
        return view('post.show', compact('post'));
    }
    public function update(Request $request,$id)
    {
        $post = Post::findOrFail($id);
        abort_if($post->user_id !== auth()->id(), 403);
        $post->update([
            'caption' => $request->caption
        ]);
        return back();
    }
    public function destroy(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $currentUser = auth()->user();
        if ($post->user_id !== auth()->id()) {
            abort_if(!($currentUser instanceof \App\Models\User) || !$currentUser->isAdmin(), 403);
        }
        $post->delete();
        return redirect($request->input('return_url', url()->previous()));
    }
}

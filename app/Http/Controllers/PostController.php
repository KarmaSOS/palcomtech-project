<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Services\AiImageDetector;
class PostController extends Controller
{
    // Show homepage feed
    public function index()
    {
        $posts = Post::with(['user', 'images', 'likes'])->latest()->get();
        return view('index', compact('posts'));
    }
    // Store new post (max 4 images)
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'caption' => 'nullable|string'
        ]);
        // ---- AI-generated image check (runs BEFORE anything is saved) ----
        $detector = app(AiImageDetector::class);
        $highestPercent = null;

        if ($detector->enabled()) {
            $flagged = [];
            $failure = null;

            foreach ($request->file('images') as $index => $image) {
                $result = $detector->analyze($image);

                if ($result->failed()) {
                    $failure = $result->error;
                    if (!$detector->failOpen()) {
                        break; // stop early: the post will be refused anyway
                    }
                    continue;
                }

                $highestPercent = max((int) $highestPercent, (int) $result->percent());

                if ($result->flagged) {
                    $flagged[] = [
                        'position' => $index + 1,
                        'name' => $image->getClientOriginalName(),
                        'percent' => $result->percent(),
                    ];
                }
            }

            // 1) At least one image looks AI-generated -> warn, publish nothing.
            if (!empty($flagged)) {
                return back()->withInput()->with('ai_rejected', [
                    'images' => $flagged,
                    'threshold' => (int) round($detector->threshold() * 100),
                ]);
            }

            // 2) The check itself could not run and we are configured to be strict.
            if ($failure !== null && !$detector->failOpen()) {
                return back()->withInput()->with('ai_error', [
                    'message' => "We couldn't check your image(s) for AI generation right now, so the post was not published. Please try again in a moment.",
                    'detail' => config('app.debug') ? $failure : null,
                ]);
            }
        }

        // ---- All clear: publish ----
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

        return redirect('/')->with('post_ok', ['percent' => $highestPercent]);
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

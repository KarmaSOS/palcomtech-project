<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Like;
use Illuminate\Http\Request;
class LikeController extends Controller
{
    public function toggle(Post $post)
{
    $user_id = auth()->id();
    $like = Like::where('user_id', $user_id)
                ->where('post_id', $post->id)
                ->first();
    if ($like) {
        $like->delete();
        $liked = false;
    } else {
        Like::create([
            'user_id' => $user_id,
            'post_id' => $post->id
        ]);
        $liked = true;
    }
    $count = $post->likes()->count();
    return response()->json([
        'liked' => $liked,
        'count' => $count
    ]);
}
}

<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);
        $comment = Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'comment' => $request->comment
        ]);
        $comment->load('user');
        return response()->json([
            'comment' => $comment->comment,
            'user_name' => $comment->user->name,
            'user_username' => $comment->user->username,
            'profile_picture' => $comment->user->profile_picture ? asset('storage/' . $comment->user->profile_picture) : null,
        ]);
    }
}

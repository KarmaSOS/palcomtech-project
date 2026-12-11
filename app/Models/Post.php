<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Post extends Model
{
    protected $fillable = [
        'user_id',
        'image_path',
        'caption',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(PostImage::class);
    }
    public function likes()
    {
        return $this->hasMany(\App\Models\Like::class);
    }
    public function comments()
    {
        return $this->hasMany(\App\Models\Comment::class);
    }
}

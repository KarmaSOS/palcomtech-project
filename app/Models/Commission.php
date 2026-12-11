<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Commission extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
        'image',
        'slots',
        'slots_taken',
        'status',
    ];
    public function getImagePathsAttribute()
    {
        if (!$this->image) {
            return [];
        }
        $decoded = json_decode($this->image, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
        return [$this->image];
    }
    public function getImageUrlsAttribute()
    {
        return array_map(function ($path) {
            return asset('storage/' . $path);
        }, $this->imagePaths);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function requests()
    {
        return $this->hasMany(CommissionRequest::class);
    }
}

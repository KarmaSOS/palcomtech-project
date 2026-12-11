<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'username',
        'profile_picture',
        'password',
        'wa_number',
        'bio',
        'terms_of_service',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function isAdmin()
    {
        return strtolower($this->username ?? $this->name) === 'admin';
    }
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
    public function sentCommissionRequests()
    {
        return $this->hasMany(CommissionRequest::class, 'from_user_id');
    }
    public function receivedCommissionRequests()
    {
        return $this->hasMany(CommissionRequest::class, 'to_user_id');
    }
}

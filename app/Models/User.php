<?php
namespace App\Models;

use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'name',
        'username',
        'email',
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

    /**
     * Terms of service as safe HTML for display.
     * (Old plain-text terms are converted to paragraphs; rich text is re-sanitised on output.)
     */
    public function getTermsHtmlAttribute(): string
    {
        return HtmlSanitizer::clean($this->terms_of_service);
    }

    /**
     * Number of unread inbox notifications for this user:
     *  - new requests sent to them that they have not marked as read yet (still pending)
     *  - accepted / declined updates on requests they sent that they have not read yet
     */
    public function unreadNotificationsCount(): int
    {
        $newRequests = CommissionRequest::where('to_user_id', $this->id)
            ->where('status', 'pending')
            ->where('owner_read', false)
            ->count();

        $updates = CommissionRequest::where('from_user_id', $this->id)
            ->whereIn('status', ['accepted', 'refused'])
            ->where('is_read', false)
            ->count();

        return $newRequests + $updates;
    }
}

<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
/**
 * CommissionRequest represents a user's request for a specific commission.
 *
 * It stores the commission reference, requester, owner, optional message,
 * uploaded reference image, acceptance of terms, status, read state, and
 * an optional rejection reason.
 */
class CommissionRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'commission_id',
        'from_user_id',
        'to_user_id',
        'description',
        'reference_image',
        'accepted_tos',
        'status',
        'is_read',
        'owner_read',
        'rejection_reason',
    ];
    protected $casts = [
        'accepted_tos' => 'boolean',
        'is_read' => 'boolean',
        'owner_read' => 'boolean',
    ];
    public function commission()
    {
        // Relationship to the Commission being requested.
        return $this->belongsTo(Commission::class);
    }
    public function getReferenceImagePathsAttribute()
    {
        if (!$this->reference_image) {
            return [];
        }
        $decoded = json_decode($this->reference_image, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
        return [$this->reference_image];
    }
    public function getReferenceImageUrlsAttribute()
    {
        return array_map(function ($path) {
            return asset('storage/' . $path);
        }, $this->referenceImagePaths);
    }
    public function fromUser()
    {
        // Relationship to the user who submitted the request.
        return $this->belongsTo(User::class, 'from_user_id');
    }
    public function toUser()
    {
        // Relationship to the commission owner who receives the request.
        return $this->belongsTo(User::class, 'to_user_id');
    }
}

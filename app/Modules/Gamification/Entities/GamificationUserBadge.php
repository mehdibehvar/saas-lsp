<?php

namespace App\Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationUserBadgeFactory;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $user_id
 * @property int $badge_id
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  GamificationBadge $badge
 * @property-read  User $user
 */
class GamificationUserBadge extends Model
{
    use HasFactory;

    protected $table = 'gamification_user_badges';

    protected $guarded = ['id'];

    protected static function newFactory()
    {
        return GamificationUserBadgeFactory::new();
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(GamificationBadge::class, 'badge_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

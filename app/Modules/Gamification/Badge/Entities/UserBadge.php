<?php

namespace App\Modules\Gamification\Badge\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\Gamification\Badge\Database\Factories\UserBadgeFactory;

/**
 * @property-read int $id
 * @property int $user_id
 * @property int $badge_id
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  Badge $badge
 * @property-read  User $user
 */
class UserBadge extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

    protected $table = 'gamification_user_badges';

    protected $guarded = ['id'];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('User badge', 'نشان کاربر');
	}

    protected static function newFactory()
    {
        return UserBadgeFactory::new();
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class, 'badge_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function userHaveBadge($userId, $badgeId)
    {
        return self::query()
            ->where('user_id', '=', $userId)
            ->where('badge_id', '=', $badgeId)
            ->exists();
    }
}

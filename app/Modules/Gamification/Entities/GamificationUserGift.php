<?php

namespace App\Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationUserGiftFactory;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $user_id
 * @property int $gift_id
 * @property int $unlock_condition_id
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  GamificationGift $gift
 * @property-read  User $user
 */
class GamificationUserGift extends Model
{
    use HasFactory;

    protected $table = 'gamification_user_badges';

    protected $guarded = ['id'];

    protected static function newFactory()
    {
        return GamificationUserGiftFactory::new();
    }

    public function gift(): BelongsTo
    {
        return $this->belongsTo(GamificationGift::class, 'gift_id');
    }

    public function unlockCondition(): BelongsTo
    {
        return $this->belongsTo(GamificationGiftUnlockCondition::class, 'unlock_condition_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

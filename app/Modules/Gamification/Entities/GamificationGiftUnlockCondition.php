<?php

namespace Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationGiftFactory;
use App\Modules\Gamification\Database\factories\GamificationGiftUnlockConditionFactory;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $gift_id
 * @property int $user_id_column
 * @property string $title
 * @property string $event
 *
 * @property json $condition
 *
 * @property Carbon $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read  GamificationGift $gift
 */
class GamificationGiftUnlockCondition extends Model
{
    use HasFactory;

    protected $table = 'gamification_gift_unlock_conditions';

    protected $guarded = ['id'];

    protected $dates = ['expires_at'];

    protected $casts = ['condition' => 'array'];

    protected static function newFactory()
    {
        return GamificationGiftUnlockConditionFactory::new();
    }

    public function gift(): BelongsTo
    {
        return $this->belongsTo(GamificationGift::class, 'gift_id');
    }
}

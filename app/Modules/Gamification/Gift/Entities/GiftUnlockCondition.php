<?php

namespace App\Modules\Gamification\Gift\Entities;

use App\Core\Platform\Event\Traits\HasEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\Gamification\Gift\Database\Factories\GiftUnlockConditionFactory;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $gift_id
 * @property int $user_id_column
 * @property string $title
 * @property int $event_id
 * @property int $priority
 *
 * @property json $condition
 *
 * @property Carbon $expires_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read  Gift $gift
 */
class GiftUnlockCondition extends Model
{
    use HasFactory, HasEvent;

    protected $table = 'gamification_gift_unlock_conditions';

    protected $guarded = ['id'];

    protected $dates = ['expires_at'];

    protected $casts = ['condition' => 'array'];

    protected static function newFactory()
    {
        return GiftUnlockConditionFactory::new();
    }

    public function gift(): BelongsTo
    {
        return $this->belongsTo(Gift::class, 'gift_id');
    }
}

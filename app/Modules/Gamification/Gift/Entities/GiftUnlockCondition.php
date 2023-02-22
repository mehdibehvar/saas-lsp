<?php

namespace App\Modules\Gamification\Gift\Entities;

use App\Core\Event\Entities\Event;
use App\Core\Event\Traits\HasEvent;
use App\Modules\Gamification\Gift\Database\Factories\GiftUnlockConditionFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
 * @property \Illuminate\Support\Carbon $expires_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  Gift $gift
 * @property-read  Event $event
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

<?php

namespace App\Modules\Gamification\Gift\Entities;

use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Traits\HasEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\Gamification\Gift\Database\Factories\GiftUnlockConditionFactory;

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
    use EntityHasMetadataTrait;

    protected $table = 'gamification_gift_unlock_conditions';

    protected $guarded = ['id'];

    protected $dates = ['expires_at'];

    protected $casts = ['condition' => 'array'];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Gift unlock condition', 'شرط آزاد شدن هدیه');
	}

    protected static function newFactory()
    {
        return GiftUnlockConditionFactory::new();
    }

    public function gift(): BelongsTo
    {
        return $this->belongsTo(Gift::class, 'gift_id');
    }
}

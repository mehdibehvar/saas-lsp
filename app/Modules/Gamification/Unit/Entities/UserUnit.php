<?php

namespace App\Modules\Gamification\Unit\Entities;

use App\Core\Platform\Event\Entities\Event;
use App\Modules\Gamification\Unit\Database\Factories\UserUnitFactory;
use App\Core\User\Entities\User;
use App\Modules\Gamification\Unit\Enums\UserUnitType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property UserUnitType $type
 * @property int $unit_id
 * @property int $event_id
 * @property int $from_id
 * @property int $to_id
 * @property int $actor_id
 * @property int $count
 * @property string $entity_type
 * @property int $entity_id
 * @property json $spent_details
 * @property json $payload
 * @property \Illuminate\Support\Carbon $expired_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  Unit $unit
 * @property-read  User $form
 * @property-read  User $to
 * @property-read  Event $event
 */
class UserUnit extends Model
{
    use HasFactory;

    protected $table = 'gamification_user_units';

    protected $guarded = ['id'];

    protected $dates = ['expired_at'];

    protected $casts = [
        'type' => UserUnitType::class,
        'spent_details' => 'array',
        'payload' => 'array',
    ];

    protected static function newFactory()
    {
        return UserUnitFactory::new();
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function from(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_id');
    }

    public function to(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_id');
    }
}

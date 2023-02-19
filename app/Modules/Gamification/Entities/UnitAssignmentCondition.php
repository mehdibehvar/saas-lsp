<?php

namespace App\Modules\Gamification\Entities;

use App\Core\Event\Entities\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Gamification\Database\factories\UnitAssignmentConditionFactory;

/**
 * @property-read int $id
 * @property int $unit_id
 * @property int $event_id
 * @property string $user_id_column
 * @property int $count
 * @property int $priority
 *
 * @property json $condition
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  Unit $unit
 * @property-read  Event $event
 */
class UnitAssignmentCondition extends Model
{
    use HasFactory;

    protected $table = 'gamification_unit_assignment_conditions';

    protected $guarded = ['id'];

    protected $casts = [
        'condition' => 'array',
    ];

    protected static function newFactory()
    {
        return UnitAssignmentConditionFactory::new();
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}

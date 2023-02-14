<?php

namespace App\Modules\Gamification\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Gamification\Database\factories\UnitAssignmentConditionFactory;

/**
 * @property-read int $id
 * @property int $unit_id
 * @property string $event
 * @property string $user_id_column
 * @property int $count
 *
 * @property json $condition
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  Unit $unit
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
}

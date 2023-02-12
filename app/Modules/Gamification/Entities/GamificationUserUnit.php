<?php

namespace App\Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationUserUnitFactory;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property string $type
 * @property int $unit_id
 * @property int $from_id
 * @property int $to_id
 * @property int $count
 * @property string $entity_type
 * @property int $entity_id
 * @property json $spent_details
 * @property json $payload
 * @property \Illuminate\Support\Carbon $expired_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  GamificationUnit $unit
 * @property-read  User $form
 * @property-read  User $to
 */
class GamificationUserUnit extends Model
{
    use HasFactory;

    protected $table = 'gamification_user_units';

    protected $guarded = ['id'];

    protected $dates = ['expired_at'];

    protected static function newFactory()
    {
        return GamificationUserUnitFactory::new();
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(GamificationUnit::class, 'unit_id');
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

<?php

namespace Modules\Gamification\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read int $id
 * @property string $type
 * @property string $name_en
 * @property string $name_fa
 * @property string $icon_image
 * @property string $icon_code
 * @property boolean $is_buyable
 * @property integer $price
 *
 * @property json $payload
 * @property json $convert_conditions
 * @property json $transfer_conditions
 * @property json $access_for
 * @property json $cashable_for
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class GamificationUnit extends Model
{
    use HasFactory;

    protected $table = 'gamification_units';

    protected $guarded = ['id'];

    protected $casts = [
        'is_buyable' => 'boolean',
        'cashable_for' => 'array',
        'access_for' => 'array',
        'transfer_conditions' => 'array',
        'convert_conditions' => 'array',
        'payload' => 'array',
    ];

    protected static function newFactory()
    {
        return GamificationUnitFactory::new();
    }

}

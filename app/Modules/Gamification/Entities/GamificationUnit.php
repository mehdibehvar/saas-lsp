<?php

namespace App\Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationUnitFactory;
use App\Modules\Gamification\Enums\UnitType;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read int $id
 * @property UnitType $type
 * @property string $name_en
 * @property string $name_fa
 * @property string $icon_image
 * @property string $icon_code
 * @property boolean $is_buyable
 * @property boolean $is_active
 * @property boolean $is_cashable
 * @property integer $price
 *
 * @property json $payload
 * @property json $convert_conditions
 * @property json $transfer_conditions
 * @property json $access_for
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class GamificationUnit extends Model
{
    use HasFactory, HasAttachment;

    protected $table = 'gamification_units';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => UnitType::class,
        'is_buyable' => 'boolean',
        'is_cashable' => 'boolean',
        'is_active' => 'boolean',
        'access_for' => 'array',
        'transfer_conditions' => 'array',
        'convert_conditions' => 'array',
        'payload' => 'array',
    ];

    protected static function newFactory()
    {
        return GamificationUnitFactory::new();
    }

    public function canConvert(): bool
    {
        return isset($this->convert_conditions['can_convert']) && $this->convert_conditions['can_convert'] == 1;
    }

    public function canTransfer(): bool
    {
        return isset($this->transfer_conditions['can_transfer']) && $this->transfer_conditions['can_transfer'] == 1;
    }

    public function userUnits(): HasMany
    {
        return $this->hasMany(GamificationUserUnit::class, 'unit_id');
    }

    public function totalUsedUnits()
    {
        return $this->userUnits()->sum('count');
    }
}

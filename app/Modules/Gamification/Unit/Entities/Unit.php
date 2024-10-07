<?php

namespace App\Modules\Gamification\Unit\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\Gamification\Unit\Database\Factories\UnitFactory;
use App\Modules\Gamification\Unit\Enums\UnitType;
use App\Modules\Gamification\Unit\Enums\UserUnitType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property UnitType $type
 * @property string $name_en
 * @property string $name_fa
 * @property string $icon_url
 * @property boolean $is_buyable
 * @property boolean $is_active
 * @property boolean $is_cashable
 * @property integer $price
 *
 * @property json $payload
 * @property json $convert_conditions
 * @property json $transfer_conditions
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Unit extends BaseModel implements HasCoreMedia
{
    use HasFactory, HasAttachment, InteractsWithCoreMedia, AppendsAttributesToArray;

    protected $table = 'gamification_units';

    protected $guarded = ['id'];

    protected $casts = [
        'type' => UnitType::class,
        'is_buyable' => 'boolean',
        'is_cashable' => 'boolean',
        'is_active' => 'boolean',
        'transfer_conditions' => 'array',
        'convert_conditions' => 'array',
        'payload' => 'array',
    ];

    public function getAppendToArray(): array
    {
        return ['icon'];
    }

    protected static function newFactory()
    {
        return UnitFactory::new();
    }

    public static function getSumEarnUnits(User $user, $unitId): int
    {
        return UserUnit::query()
            ->where('type', '=', UserUnitType::EARN->value)
            ->where('to_id', '=', $user->getKey())
            ->where('unit_id', '=', $unitId)
            ->sum('count');
    }

    public static function getSumSpentUnits(User $user, $unitId): int
    {
        return UserUnit::query()
            ->where('type', '=', UserUnitType::SPENT->value)
            ->where('to_id', '=', $user->getKey())
            ->where('unit_id', '=', $unitId)
            ->sum('count');
    }

    public static function getSumAvailableUnits(User $user, $unitId): int
    {
        $earnUserUnits = self::getSumEarnUnits($user, $unitId);
        $spentUserUnits = self::getSumSpentUnits($user, $unitId);

        return $earnUserUnits - $spentUserUnits;
    }

    public function getTransferConditionsPositions(): array
    {
        $positions = $this->transfer_conditions['positions'] ?? [];
        if (count($positions) <= 0) {
            return [];
        }

        return Position::query()
            ->whereIn('name_en', $positions)
            ->get(['name_en', 'name_fa', 'id'])->toArray();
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
        return $this->hasMany(UserUnit::class, 'unit_id');
    }

    public function totalUsedUnits()
    {
        return $this->userUnits()->sum('count');
    }

    public function getIconAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::LOGO, MediaTransformTypeEnum::IMAGE);
    }

    public function getModuleName(): string
    {
        return 'gamification';
    }
}

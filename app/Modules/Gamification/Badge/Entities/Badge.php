<?php

namespace App\Modules\Gamification\Badge\Entities;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Modules\HR\Shared\Entities\Position;
use App\Models\BaseModel;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\Gamification\Badge\Database\Factories\BadgeFactory;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property string $name_en
 * @property string $name_fa
 * @property string $icon_url
 * @property boolean $is_active
 *
 * @property string $badge_group
 * @property int $order_in_group
 *
 * @property json $assignment_conditions
 * @property json $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Badge extends BaseModel implements HasCoreMedia
{
    use HasFactory, HasAttachment, InteractsWithCoreMedia;

    protected $table = 'gamification_badges';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'payload' => 'array',
        'assignment_conditions' => 'array',
    ];

    protected static function newFactory()
    {
        return BadgeFactory::new();
    }

    public function getAssignmentConditionsPositions(): array
    {
        $positions = $this->assignment_conditions['positions'] ?? [];
        if (count($positions) <= 0) {
            return [];
        }

        return Position::query()
            ->whereIn('name_en', $positions)
            ->get(['name_en', 'name_fa', 'id'])->toArray();
    }

    public function icon(): Attribute
    {
        return Attribute::make(
            get: fn() => MediaTransformUtility::handle($this, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE)
        );
    }
}

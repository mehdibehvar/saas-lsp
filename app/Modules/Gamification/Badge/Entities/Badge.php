<?php

namespace App\Modules\Gamification\Badge\Entities;

use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Eloquent\Model;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\Gamification\Badge\Database\Factories\BadgeFactory;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property string $name_en
 * @property string $name_fa
 * @property string $icon_image
 * @property string $icon_code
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
class Badge extends Model
{
    use HasFactory, HasAttachment;
    use EntityHasMetadataTrait;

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

    public function metadata(): EntityMetadata
    {
        return new EntityMetadata('Badge', 'نشان');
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

}

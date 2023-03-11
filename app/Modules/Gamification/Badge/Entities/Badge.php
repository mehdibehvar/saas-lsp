<?php

namespace App\Modules\Gamification\Badge\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\Gamification\Badge\Database\Factories\BadgeFactory;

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
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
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

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Badge', 'نشان');
	}

    protected static function newFactory()
    {
        return BadgeFactory::new();
    }
}

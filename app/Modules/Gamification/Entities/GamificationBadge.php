<?php

namespace App\Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationBadgeFactory;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
class GamificationBadge extends Model
{
    use HasFactory, HasAttachment;

    protected $table = 'gamification_badges';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'payload' => 'array',
        'assignment_conditions' => 'array',
    ];

    protected static function newFactory()
    {
        return GamificationBadgeFactory::new();
    }
}

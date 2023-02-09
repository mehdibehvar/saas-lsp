<?php

namespace Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationBadgeFactory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property-read int $id
 * @property string $name_en
 * @property string $name_fa
 * @property string $icon_image
 * @property string $icon_code
 *
 * @property string $badge_group
 * @property int $order_in_gorup
 *
 * @property json $assignment_conditions
 * @property json $payload
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class GamificationBadge extends Model
{
    use HasFactory;

    protected $table = 'gamification_badges';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
        'assignment_conditions' => 'array',
    ];

    protected static function newFactory()
    {
        return GamificationBadgeFactory::new();
    }
}

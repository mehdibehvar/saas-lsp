<?php

namespace App\Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationGiftFactory;
use App\Modules\Gamification\Enums\GiftAccessMode;
use App\Modules\Gamification\Enums\GiftType;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\Organization\Entities\Organization;

/**
 * @property-read int $id
 * @property int $organization_id
 * @property int $creator_id
 * @property string $title
 * @property string $description
 * @property int $price_value
 * @property GiftAccessMode $access_mode
 * @property GiftType $gift_type
 * @property boolean $is_active
 *
 * @property json $gift_meta
 *
 * @property Illuminate\Support\Carbon $created_at
 * @property Illuminate\Support\Carbon $updated_at
 *
 * @property-read Organization $organization
 * @property-read User $creator
 */
class GamificationGift extends Model
{
    use HasFactory;

    protected $table = 'gamification_gifts';

    protected $guarded = ['id'];

    protected $casts = [
        'gift_type' => GiftType::class,
        'access_mode' => GiftAccessMode::class,
        'is_active' => 'boolean',
    ];

    protected static function newFactory()
    {
        return GamificationGiftFactory::new();
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}

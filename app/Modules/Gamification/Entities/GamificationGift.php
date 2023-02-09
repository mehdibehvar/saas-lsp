<?php

namespace Modules\Gamification\Entities;

use App\Modules\Gamification\Database\factories\GamificationGiftFactory;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\Organization\Entities\Organization;

/**
 * @property-read int $id
 * @property int $organization_id
 * @property int $creator_id
 * @property string $title
 * @property string $description
 * @property string $access_mode
 * @property string $gift_type
 * @property int $price_value
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read  Organization $organization
 * @property-read  User $creator
 */
class GamificationGift extends Model
{
    use HasFactory;

    protected $table = 'gamification_gifts';

    protected $guarded = ['id'];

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

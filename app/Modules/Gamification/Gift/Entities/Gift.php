<?php

namespace App\Modules\Gamification\Gift\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Gamification\Gift\Enums\GiftType;
use App\Modules\Organization\Entities\Organization;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Modules\Gamification\Gift\Enums\GiftAccessMode;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\Gamification\Gift\Database\Factories\GiftFactory;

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
class Gift extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

    protected $table = 'gamification_gifts';

    protected $guarded = ['id'];

    protected $casts = [
        'gift_type' => GiftType::class,
        'access_mode' => GiftAccessMode::class,
        'is_active' => 'boolean',
        'gift_meta' => 'array',
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Gift', 'هدیه');
	}

    protected static function newFactory()
    {
        return GiftFactory::new();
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

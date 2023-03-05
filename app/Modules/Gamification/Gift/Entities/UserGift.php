<?php

namespace App\Modules\Gamification\Gift\Entities;

use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Modules\Gamification\Gift\Database\Factories\UserGiftFactory;

/**
 * @property-read int $id
 * @property int $user_id
 * @property int $gift_id
 * @property int $unlock_condition_id
 * @property array $payload
 *
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 *
 * @property-read  Gift $gift
 * @property-read  User $user
 */
class UserGift extends Model
{
    use HasFactory;
    use EntityHasMetadataTrait;

    protected $table = 'gamification_user_gifts';

    protected $guarded = ['id'];

    protected $casts = [
        'payload' => 'array',
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('User gift', 'هدیه کاربر');
	}

    protected static function newFactory()
    {
        return UserGiftFactory::new();
    }

    public function gift(): BelongsTo
    {
        return $this->belongsTo(Gift::class, 'gift_id');
    }

    public function unlockCondition(): BelongsTo
    {
        return $this->belongsTo(GiftUnlockCondition::class, 'unlock_condition_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

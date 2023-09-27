<?php

namespace App\Core\User\Entities;

use App\Core\User\Enums\UsermetaType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $user_id
 * @property string $meta_key
 * @property string $meta_value
 *
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read User $user
 */
class UserSetting extends Model
{
    protected $table = 'usermeta';

    protected $guarded = ['id'];

    protected $hidden = ['type'];

    protected $attributes = [
        'type' => UsermetaType::Settings
    ];

    public static function getValue(int $userId, string $key): ?string
    {
        /* @var ?self $setting */
        $setting = self::query()
            ->where('meta_key', '=', $key)
            ->where('user_id', '=', $userId)
            ->first();

        return $setting?->meta_value;
    }

    public static function setValue(int $userId, string $key, string $value): void
    {
        self::query()
            ->updateOrCreate(
                ['meta_key' => $key, 'user_id' => $userId],
                ['meta_value' => $value]
            );
    }

    public static function dropKey(int $userId, string $key): bool
    {
        return self::query()
            ->where('user_id', '=', $userId)
            ->where('meta_key', '=', $key)
            ->delete();
    }

    // Set default where condition for type column.
    public function newQuery(){
        return parent::newQuery()
            ->where('type', '=', UsermetaType::Settings);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

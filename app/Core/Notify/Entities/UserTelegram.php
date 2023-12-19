<?php

namespace App\Core\Notify\Entities;

use App\Casts\EncryptCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\User\Entities\User;

/**
 * @property int $id
 * @property int $user_id
 * @property string $chat_id
 * @property string $first_name
 * @property string $last_name
 * @property string $mobile
 * @property string $user_name
 */
class UserTelegram extends Model
{
    protected $table = 'notify_user_telegram';

    protected $guarded = ['id'];

    protected $casts = [
        'chat_id' => EncryptCast::class,
        'username' => EncryptCast::class
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

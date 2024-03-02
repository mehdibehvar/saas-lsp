<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Entities;

use App\Casts\EncryptCast;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int    $id
 * @property int    $user_id
 * @property string $chat_id
 * @property string $first_name
 * @property string $last_name
 * @property string $mobile
 * @property string $user_name
 */
class UserTelegram extends BaseModel
{
    protected $table = 'notify_user_telegram';

    protected $guarded = ['id'];

    protected $casts = [
        'chat_id'  => EncryptCast::class,
        'username' => EncryptCast::class,
    ];

    public array $protectedFields = [
        'first_name',
        'last_name',
        'mobile',
        'username',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

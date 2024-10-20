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

namespace App\Core\User\Entities;

use App\Core\User\Enums\UsermetaType;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int    $id
 * @property int    $user_id
 * @property string $meta_key
 * @property string $meta_value
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property User   $user
 */
class UserSetting extends BaseModel
{
    protected $table = 'user_metas';

    protected $guarded = ['id'];

    protected $hidden = ['type'];

    protected $attributes = [
        'type' => UsermetaType::Settings,
    ];

    // Set default where condition for type column.
    public function newQuery()
    {
        return parent::newQuery()
            ->where('type', '=', UsermetaType::Settings)
        ;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

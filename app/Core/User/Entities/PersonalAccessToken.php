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

use Carbon\Carbon;

/**
 * @property int    $id
 * @property string $tokenable_type
 * @property int    $tokenable_id
 * @property string $name
 * @property string $token
 * @property string $user_agent
 * @property string $fingerprint
 * @property string $ip
 *
 * Casts
 * @property object $abilities
 *
 * Dates
 * @property Carbon $last_used_at
 * @property Carbon $expires_at
 * @property Carbon $logout_at
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class PersonalAccessToken extends \Laravel\Sanctum\PersonalAccessToken
{
    protected $guarded = ['id'];

    protected $fillable = [];
}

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

namespace App\Core\Notify\Utilities;

class NotificationVariables
{
    public static function getAll(): array
    {
        return [
            '#user.id#'           => static fn (array $userInfo) => $userInfo['user_id'] ?? $userInfo['id'] ?? null,
            '#user.mobile#'       => static fn (array $userInfo) => $userInfo['mobile'] ?? null,
            '#user.email#'        => static fn (array $userInfo) => $userInfo['email'] ?? null,
            '#user.username#'     => static fn (array $userInfo) => $userInfo['username'] ?? null,
            '#user.full_name#'    => static fn (array $userInfo) => $userInfo['full_name'] ?? null,
            '#user.display_name#' => static fn (array $userInfo) => $userInfo['full_name'] ?? null,
        ];
    }
}

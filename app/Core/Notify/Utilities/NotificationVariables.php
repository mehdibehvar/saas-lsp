<?php

namespace App\Core\Notify\Utilities;

class NotificationVariables
{
    public static function getAll(): array
    {
        return [
            '#user.id#' => fn (array $userInfo) => $userInfo['user_id'] ?? null,
            '#user.mobile#' => fn (array $userInfo) => $userInfo['mobile'] ?? null,
            '#user.email#' => fn (array $userInfo) => $userInfo['email'] ?? null,
            '#user.username#' => fn (array $userInfo) => $userInfo['username'] ?? null,
            '#user.full_name#' => fn (array $userInfo) => $userInfo['full_name'] ?? null,
        ];
    }
}

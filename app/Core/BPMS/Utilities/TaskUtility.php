<?php

namespace App\Core\BPMS\Utilities;

use App\Core\User\Entities\User;

class TaskUtility
{
    public static function findUser(?string $mobile, ?string $email, ?int $userId = null): ?User
    {
        if (!empty($userId)) {
            $user = User::query()->find($userId);
        }

        if (empty($user) && !empty($mobile)) {
            $user = User::findByMobile($mobile);
        }

        if (empty($user) && !empty($email)) {
            $user = User::findByEmail($email);
        }

        return $user ?? null;
    }
}

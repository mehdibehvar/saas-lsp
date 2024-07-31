<?php

namespace App\Core\BPMS\Utilities;

use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;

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

    public static function getRelatedEntityTitle(?BaseModelContract $entity): string
    {
        if (null === $entity) {
            return 'نامشخص';
        }

        return $entity->title ?? ($entity->name_fa ?? ($entity->title_fa ?? 'نامشخص'));
    }
}

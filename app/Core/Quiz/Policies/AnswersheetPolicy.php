<?php

namespace App\Core\Quiz\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\User\Entities\User;

class AnswersheetPolicy extends Policy
{
    public function viewAny(User $user)
    {
        if ($this->hasAccessByRole($user, RoleLevel::Reader)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function view(User $user, int $answersheetId)
    {
        $answersheet = Answersheet::query()->find($answersheetId);

        if (
            $answersheet->quiz?->productItem?->product &&
            $this->hasAccessByFaculty($user, $answersheet->quiz->productItem->product)
        ) {
            return AccessResponse::allow();
        }

        if ($this->hasAccessByRole($user, RoleLevel::Editor)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function update(User $user, int $answersheetId)
    {
        $answersheet = Answersheet::query()->find($answersheetId);

        if (
            $this->hasAccessByFaculty($user, $answersheet->quiz->productItem->product)
        ) {
            return AccessResponse::allow();
        }

        if ($this->hasAccessByRole($user, RoleLevel::Editor)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }
}

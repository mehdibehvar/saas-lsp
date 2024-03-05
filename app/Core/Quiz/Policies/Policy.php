<?php

namespace App\Core\Quiz\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;

abstract class Policy
{
    protected string $module = 'quiz';

    protected const forbiddenMessage = 'شما به این بخش دسترسی ندارید.';

    protected function hasAccessByRole(User $user, RoleLevel $roleLevel): bool
    {
        return has_min_access($roleLevel, $this->module, $user);
    }

    protected function hasAccessByFaculty(User $user, Product $product): bool
    {
        if ($product->userFaculty()->where('users.id', $user->id)->exists()) {
            return true;
        }

        return false;
    }
}
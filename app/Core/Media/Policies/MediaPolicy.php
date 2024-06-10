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

namespace App\Core\Media\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Auth\Access\Response;

class MediaPolicy extends Policy
{
    protected string $module = 'media';

//    public function viewAny(User $user): Response
//    {
//        if (has_min_access(RoleLevel::Reader, 'media', $user)) {
//            return AccessResponse::allow();
//        }
//
//        return AccessResponse::deny();
//    }
//
//    public function create(User $user): Response
//    {
//        if (has_min_access(RoleLevel::Editor, 'media', $user)) {
//            return AccessResponse::allow();
//        }
//
//        return AccessResponse::deny();
//    }
//
//    public function view(User $user, MediaEntityContract $media): Response
//    {
//        if (has_min_access(RoleLevel::Reader, 'media', $user)) {
//            return AccessResponse::allow();
//        }
//        if ($media->user_id === $user->id) {
//            return AccessResponse::allow();
//        }
//
//        return AccessResponse::deny();
//    }
//
//    public function update(User $user, MediaEntityContract $media): Response
//    {
//        if (has_min_access(RoleLevel::Editor, 'media', $user)) {
//            return AccessResponse::allow();
//        }
//        if ($media->user_id === $user->id) {
//            return AccessResponse::allow();
//        }
//
//        return AccessResponse::deny();
//    }
//
//    public function delete(User $user, MediaEntityContract $media): Response
//    {
//        if (has_min_access(RoleLevel::Editor, 'media', $user)) {
//            return AccessResponse::allow();
//        }
//        if ($media->user_id === $user->id) {
//            return AccessResponse::allow();
//        }
//
//        return AccessResponse::deny();
//    }

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        return $entity->user_id == $user->id;
    }
}

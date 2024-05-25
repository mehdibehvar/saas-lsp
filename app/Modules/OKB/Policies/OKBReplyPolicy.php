<?php

declare(strict_types=1);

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

namespace App\Modules\OKB\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;

class OKBReplyPolicy extends Policy
{
    protected string $module = 'okb';

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function like(User $user, BaseModelContract $entity)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, BaseModelContract $entity): AccessResponse
    {
        if ($this->isOwner($user, $entity)) {
            return AccessResponse::allow();
        }

        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function verify(User $user, Topic $topic, Reply $reply)
    {
        if ($topic->status === TopicStatus::RESOLVED) {
            return AccessResponse::deny('شما قبلا پاسخ تیکت را انتخاب کرده اید.');
        }

        return $this->isTopicOwner($user, $topic) || has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        // @var Reply $entity
        return $user->id === $entity->replier_id;
    }

    protected function isTopicOwner(User $user, OKBTopic $topic): bool
    {
        return $user->id === $topic->creator_id;
    }
}

<?php

namespace App\Modules\Support\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Model;

class TopicPolicy extends Policy
{
    protected string $module = 'support';

    public function isOwner(User $user, Model $entity): bool
    {
        /** @var Topic $entity */
        return $entity->creator_id == $user->id;
    }

    public function close(User $user, Topic $topic)
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user) || $topic->creator_id == $user->id
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }
}

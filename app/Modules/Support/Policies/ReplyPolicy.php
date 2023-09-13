<?php

namespace App\Modules\Support\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Model;

class ReplyPolicy extends Policy
{
    protected string $module = 'support';

    protected function isOwner(User $user, Model $entity): bool
    {
        /* @var Reply $entity */
        return $user->id == $entity->replier_id;
    }

    protected function isTopicOwner(User $user, Topic $topic): bool
    {
        return $user->id == $topic->creator_id;
    }

    public function verify(User $user, Topic $topic, Reply $reply)
    {
        return $this->isTopicOwner($user, $topic) || has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny($this->errorMessage);
    }
}

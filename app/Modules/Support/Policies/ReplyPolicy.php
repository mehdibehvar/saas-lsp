<?php

namespace App\Modules\Support\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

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

    public function delete(User $user, Model $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user) || $this->isOwner($user, $entity)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function verify(User $user, Topic $topic, Reply $reply)
    {
        if ($topic->status == TopicStatus::RESOLVED) {
            return AccessResponse::deny('شما قبلا پاسخ تیکت را انتخاب کرده اید.');
        }
        if ($topic->status == TopicStatus::CLOSED) {
            return AccessResponse::deny('تیکت شما بسته شده است.');
        }

        return $this->isTopicOwner($user, $topic) || has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }
}

<?php

namespace App\Modules\OKB\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\OKB\Entities\OKBTopic;

// TODO: develop TopicPolicy.
class OKBTopicPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function view(User $user, OKBTopic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, OKBTopic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, OKBTopic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function like(User $user, OKBTopic $topic)
    {
        return AccessResponse::allow();
    }

    public function close(User $user, OKBTopic $topic)
    {
        return AccessResponse::allow();
    }
}

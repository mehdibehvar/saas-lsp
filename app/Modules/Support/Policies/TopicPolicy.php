<?php

namespace Modules\Support\Policies;

use App\Services\ResponseFactory\AccessResponse;
use Core\User\Entities\User;
use Modules\Support\Entities\Topic;

// TODO: develop TopicPolicy.
class TopicPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function view(User $user, Topic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Topic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Topic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function vote(User $user, Topic $topic)
    {
        return AccessResponse::allow();
    }

    public function close(User $user, Topic $topic)
    {
        return AccessResponse::allow();
    }
}

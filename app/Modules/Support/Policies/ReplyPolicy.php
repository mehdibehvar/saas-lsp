<?php

namespace Modules\Support\Policies;

use App\Services\ResponseFactory\AccessResponse;
use Core\User\Entities\User;
use Modules\Support\Entities\Reply;
use Modules\Support\Entities\Topic;

// TODO: develop ReplyPolicy.
class ReplyPolicy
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

    public function create(User $user, Topic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Topic $topic, Reply $reply): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Topic $topic, Reply $reply): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function verify(User $user, Topic $topic, Reply $reply)
    {
        return AccessResponse::allow();
    }

    public function vote(User $user, Topic $topic, Reply $reply)
    {
        return AccessResponse::allow();
    }
}

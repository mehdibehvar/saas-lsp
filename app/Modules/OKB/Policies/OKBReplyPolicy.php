<?php

namespace Modules\OKB\Policies;

use App\Services\ResponseFactory\AccessResponse;
use Core\User\Entities\User;
use Modules\OKB\Entities\OKBReply;
use Modules\Support\Entities\Reply;
use Modules\OKB\Entities\OKBTopic;

// TODO: develop ReplyPolicy.
class OKBReplyPolicy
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

    public function create(User $user, OKBTopic $topic): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, OKBTopic $topic, OKBReply $reply): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, OKBTopic $topic, OKBReply $reply): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function verify(User $user, OKBTopic $topic, OKBReply $reply)
    {
        return AccessResponse::allow();
    }

    public function like(User $user, OKBTopic $topic, OKBReply $reply)
    {
        return AccessResponse::allow();
    }
}

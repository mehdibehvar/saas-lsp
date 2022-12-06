<?php

namespace Modules\Support\Policies;

use Core\User\Entities\User;
use Illuminate\Auth\Access\Response;
use Modules\Support\Entities\Topic;

class TopicPolicy
{
    public function viewAny(User $user): Response
    {
        // return Response::deny('message');
        return Response::allow();
    }

    public function view(User $user, Topic $topic): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, Topic $topic): Response
    {
        return Response::allow();
    }

    public function delete(User $user, Topic $topic): Response
    {
        return Response::allow();
    }
}

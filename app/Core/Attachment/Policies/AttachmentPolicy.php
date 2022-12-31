<?php

namespace App\Core\Attachment\Policies;


use App\Services\ResponseFactory\AccessResponse;
use Core\Attachment\Entities\Attachment;

// TODO: develop PersonaPolicies.
class AttachmentPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(User $user, Attachment $attachment): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Attachment $attachment): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Attachment $attachment): AccessResponse
    {
        return AccessResponse::allow();
    }
}

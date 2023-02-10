<?php

namespace App\Core\Attachment\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Attachment\Entities\Attachment;
use App\Core\User\Entities\User;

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

<?php

namespace App\Core\Attachment\Policies;


use App\Services\ResponseFactory\AccessResponse;

// TODO: develop PersonaPolicies.
// TODO: remove question mark before User. (?User $user => User $user)
class AttachmentPolicy
{
    public function veiwAny(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }
}

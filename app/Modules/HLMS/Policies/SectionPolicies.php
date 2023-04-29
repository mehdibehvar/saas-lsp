<?php

namespace App\Modules\HLMS\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Section;

// TODO: develop SectionPolicies.
class SectionPolicies
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user)
    {
        return AccessResponse::allow();
    }

    public function create(User $user)
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Section $section)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Section $section)
    {
        return AccessResponse::allow();
    }
}

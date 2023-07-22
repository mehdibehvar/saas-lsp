<?php

namespace App\Modules\HLMS\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;

// TODO: develop EnrollmentPolicies.
class EnrollmentPolicies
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

    public function update(User $user, Enrollment $enrollment)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Enrollment $enrollment)
    {
        return AccessResponse::allow();
    }
}

<?php

namespace App\Core\Persona\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Persona\Entities\Persona;
use App\Core\User\Entities\User;

// TODO: develop PersonaPolicies.
class PersonaPolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(User $user, Persona $persona): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function quiz(User $user, Persona $persona): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Persona $persona): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Persona $persona): AccessResponse
    {
        return AccessResponse::allow();
    }
}

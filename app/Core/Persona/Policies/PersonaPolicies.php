<?php

namespace App\Core\Persona\Policies;

use App\Services\ResponseFactory\AccessResponse;
use Core\Persona\Entities\Persona;
use Core\User\Entities\User;

// TODO: develop PersonaPolicies.
// TODO: remove question mark before User. (?User $user => User $user)
class PersonaPolicies
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(?User $user, Persona $persona): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(?User $user, Persona $persona): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(?User $user, Persona $persona): AccessResponse
    {
        return AccessResponse::allow();
    }
}

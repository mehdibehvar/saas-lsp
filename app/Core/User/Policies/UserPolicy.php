<?php

namespace App\Core\User\Policies;

use App\Core\User\Contracts\Policy;

class UserPolicy extends Policy
{
    private string $module = 'user';
}

<?php

namespace App\Core\ShortLink\Policies;

use App\Core\User\Contracts\Policy;

class ShortLinkPolicy extends Policy
{
    protected string $module = 'shortlink';
}

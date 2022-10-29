<?php

namespace Services\User\AuthService;

use Modules\User\Entities\User;

interface Authentication
{
    public function handle(AuthDTO $authDTO): User;
}

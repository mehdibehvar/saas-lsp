<?php

namespace Services\User\Authentication;

use Modules\User\Entities\User;

class Login implements Authentication
{
    public function __construct()
    {
        $this->user = new User();
    }

    public function handle(AuthDTO $authDTO): User
    {
        return $this->user::first();
    }
}

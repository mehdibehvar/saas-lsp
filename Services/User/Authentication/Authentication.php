<?php

namespace Services\User\Authentication;

use Modules\User\Entities\User;

interface Authentication
{
    public function handle(AuthDTO $authDTO): User;
}

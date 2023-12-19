<?php

namespace App\Core\Notify\Notifications\Contracts;

use App\Core\Notify\Contracts\EmailTemplateAbstract;
use App\Core\User\Entities\User;

interface EmailChannelInterface
{
    public function sendEmail(User $user, EmailTemplateAbstract $template);
}

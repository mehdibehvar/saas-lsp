<?php

namespace App\Core\Notify\Notifications\Contracts;

use App\Core\Notify\Contracts\InAppTemplateInterface;
use App\Core\User\Entities\User;

interface InAppChannelInterface
{
    public function sendInApp(User $user, InAppTemplateInterface $template);
}

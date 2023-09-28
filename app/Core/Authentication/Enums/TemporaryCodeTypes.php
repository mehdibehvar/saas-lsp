<?php

namespace App\Core\Authentication\Enums;

use App\Core\Notification\Channels\KavenegarChannel;

enum TemporaryCodeTypes: string
{
    case Mobile = 'mobile';
    case Email = 'email';

    public function isEmail()
    {
        return $this == self::Email;
    }

    public function isMobile()
    {
        return $this == self::Mobile;
    }

    public function channel()
    {
        return $this->isEmail() ? 'mail' : KavenegarChannel::class;
    }
}

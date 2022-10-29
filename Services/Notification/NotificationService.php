<?php

namespace Services\Notification;

use Services\Notification\Email\Email;
use Services\Notification\SMS\SMS;

class NotificationService
{
    private SMS $sms;
    private Email $email;

    public function __construct()
    {
        $this->email = new Email();
        $this->sms = new SMS();
    }

    public function sendSMS(): bool
    {
        return true;
    }

    public function sendEmail(): bool
    {
        return true;
    }
}

<?php

namespace App\Core\General\Services\Notification;

enum NotificationServiceType: string
{
    case Email = 'Email';
    case Sms = 'Sms';
}

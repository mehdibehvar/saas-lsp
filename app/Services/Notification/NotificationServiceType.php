<?php

namespace App\Services\Notification;

enum NotificationServiceType: string
{
    case Email = 'Email';
    case Sms = 'Sms';
}

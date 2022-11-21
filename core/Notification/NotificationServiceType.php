<?php

namespace Core\Notification;

enum NotificationServiceType: string
{
    case Email = 'Email';
    case Sms = 'Sms';
}

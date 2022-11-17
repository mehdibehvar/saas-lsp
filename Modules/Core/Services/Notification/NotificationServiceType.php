<?php

namespace Services\Notification;

enum NotificationServiceType: string
{
    case Email = 'Email';
    case Sms = 'Sms';
}

<?php

namespace App\Core\Notify\Notifications\Channels;

use Exception;
use Illuminate\Support\Facades\Mail;
use App\Core\Notify\Contracts\BaseNotificationTemplate;
use App\Core\Notify\Contracts\EmailTemplateAbstract;
use App\Core\Notify\Entities\NotificationUser;
use App\Core\Notify\Notifications\Contracts\EmailChannelInterface;
use App\Core\Notify\Notifications\Contracts\NotificationChannelInterface;
use App\Core\Notify\Services\NotificationTemplateService\NotificationMailable;
use App\Core\User\Entities\User;

class EmailChannel implements NotificationChannelInterface, EmailChannelInterface
{
    /**
     * @throws Exception
     */
    public function send(NotificationUser $notification, BaseNotificationTemplate $template): bool
    {
        return $this->sendEmail($notification->user, $template);
    }

    public function sendEmail(User $user, EmailTemplateAbstract $template): bool
    {
        $mailable = new NotificationMailable($template);
        Mail::to($user->email)->send($mailable);

        return true;
    }
}

<?php

namespace App\Core\General\Services\Authentication\Notifications;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Notification\Entities\NotificationMessage;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OTPNotification extends Notification
{
    use Queueable;

    public function __construct(protected BusinessEvent $notificationEvent, protected NotificationMessage $notificationMessage)
    {
    }

    public function via($notifiable)
    {
        return $this->notificationMessage->channels;
    }

    public function toMail($notifiable)
    {
        $content = $this->compileMessage($this->notificationMessage->content_mail);
        $lines = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($this->compileMessage($this->notificationMessage->payload['mail_title']))
            ->markdown('vendor.notifications.email', [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => [],
            ]);
    }

    public function toArray($notifiable)
    {
        $content = $this->compileMessage($this->notificationMessage->content_app);

        return [
            'content' => preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY),
        ];
    }

    public function toSms($notifiable)
    {
        return [
            'pattern' => 'xxxxxxxxxxxxx',
            'to' => [$notifiable->mobile],
            // pattern vars
            'input_data' => [
                'name' => $notifiable->display_name,
            ],
        ];
    }

    private function compileMessage($message)
    {
        $customVariables = BusinessEventUtil::getCustomVariables($this->notificationEvent);
        foreach ($customVariables as $key => $callback) {
            if (! is_callable($callback)) {
                continue;
            }
            $message = str_replace("#$key#", $callback($this->notificationEvent), $message);
        }

        return $message;
    }
}

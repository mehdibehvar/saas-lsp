<?php

namespace App\Modules\Support\Notifications;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use RuntimeException;

class SupportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private BusinessEvent $notificationEvent, private readonly array $options)
    {
    }

    public function via($notifiable)
    {
        $channels = [];
        if (!empty($this->options['sms'])) {
            $channels[] = 'sms';
        }

        if (!empty($this->options['email'])) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail($notifiable)
    {
        if (empty($this->options['email_content'])) {
            throw new RuntimeException('The content message is empty!');
        }
        $content = $this->compileMessage($this->options['email_content']);
        $lines = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($this->options['email_title'] ?? 'اطلاع رسانی')
            ->markdown('vendor.notifications.email', [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => [],
            ]);
    }

    public function toSms($notifiable)
    {
        if (empty($this->options['sms_content'])) {
            throw new RuntimeException('The content message is empty!');
        }

        $message = $this->compileMessage($this->options['sms_content']);

        return [
            'type' => 'message',
            'to' => [$notifiable->mobile],
            'message' => $message,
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

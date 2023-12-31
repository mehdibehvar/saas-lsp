<?php

declare(strict_types=1);

namespace App\Core\BPMS\Notifications;

use App\Core\BPMS\Entities\Followup;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FollowupNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Followup $followup
    ) {
    }

    public function via($notifiable)
    {
        return $this->followup->channel->toNotificationChannel();
    }

    public function toMail($notifiable)
    {
        $content = $this->compileMessage($this->followup->payload['content']);
        $lines = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage())
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($this->compileMessage($this->followup->payload['email_title']))
            ->markdown('vendor.notifications.email', [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => [],
            ]);
    }

    public function toSms($notifiable)
    {
        return [
            'pattern' => '',
            'to' => [$notifiable->mobile ?? $this->followup->task->mobile],
            'message' => $this->compileMessage($this->followup->payload['content']),
            'data' => [
                '%token' => '',
                '%token2' => '',
                '%token3' => '',
            ],
            'template-slug' => '',
        ];
    }

    private function compileMessage($message)
    {
        $customVariableKeys = [
            'user.id' => function (Followup $followup) {
                return $followup->task->user?->id;
            },
            'user.display_name' => function (Followup $followup) {
                return $followup->task->username;
            },
            'user.email' => function (Followup $followup) {
                return $followup->task->email;
            },
            'user.mobile' => function (Followup $followup) {
                return $followup->task->mobile;
            },
        ];
        foreach ($customVariableKeys as $key => $callback) {
            if (! is_callable($callback)) {
                continue;
            }
            $message = str_replace("#{$key}#", (string) $callback($this->followup), $message);
        }

        return $message;
    }
}

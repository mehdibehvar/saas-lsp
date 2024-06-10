<?php

declare(strict_types=1);

namespace App\Core\BPMS\Notifications;

use App\Core\BPMS\Entities\Followup;
use App\Core\General\Utilities\TextVariableInjector;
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
        $content = TextVariableInjector::inject(
            $this->getCustomVariables(),
            $this->followup,
            $this->followup->payload->get('content', '')
        );
        $title = TextVariableInjector::inject(
            $this->getCustomVariables(),
            $this->followup,
            $this->followup->payload->get('email_title', '')
        );
        $lines = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage())
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($title)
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
            'message' => TextVariableInjector::inject(
                $this->getCustomVariables(),
                $this->followup,
                $this->followup->payload->get('content', '')
            ),
            'data' => [
                '%token' => '',
                '%token2' => '',
                '%token3' => '',
            ],
            'template-slug' => '',
        ];
    }

    private function getCustomVariables(): array
    {
        return [
            '#user.id#' => function (Followup $followup) {
                return $followup->task->user?->id;
            },
            '#user.display_name#' => function (Followup $followup) {
                return $followup->task->username;
            },
            '#user.email#' => function (Followup $followup) {
                return $followup->task->email;
            },
            '#user.mobile#' => function (Followup $followup) {
                return $followup->task->mobile;
            },
        ];
    }
}

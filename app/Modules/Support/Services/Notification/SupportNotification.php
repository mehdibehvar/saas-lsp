<?php

namespace App\Modules\Support\Services\Notification;

use App\Core\General\Utilities\UrlParser;
use App\Modules\Support\Entities\Topic;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use RuntimeException;

class SupportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Topic $topic, private readonly NotificationOptions $options)
    {
    }

    public function via($notifiable)
    {
        $channels = [];
        if (!$this->options->empty('sms')) {
            $channels[] = 'sms';
        }

        if (!$this->options->empty('email')) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail($notifiable)
    {
        if ($this->options->empty('email_content')) {
            throw new RuntimeException('The content message is empty!');
        }
        $content = $this->compileMessage($this->options->get('email_content'));
        $lines = preg_split('/\n|\r/', $content, -1, PREG_SPLIT_NO_EMPTY);

        return (new MailMessage)
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject($this->options->get('email_title', 'اطلاع رسانی'))
            ->markdown('vendor.notifications.email', [
                'level' => null,
                'introLines' => $lines,
                'outroLines' => [],
            ]);
    }

    public function toSms($notifiable)
    {
        if ($this->options->empty('sms_content')) {
            throw new RuntimeException('The content message is empty!');
        }

        $message = $this->compileMessage($this->options->get('sms_content'));

        return [
            'type' => 'message',
            'to' => [$notifiable->mobile],
            'message' => $message,
        ];
    }

    private function compileMessage($message)
    {
        foreach ($this->customVariables() as $key => $callback) {
            if (!is_callable($callback)) {
                continue;
            }
            $message = str_replace("#$key#", $callback($this->topic), $message);
        }

        return $message;
    }

    private function customVariables(): array
    {
        return [
            'topic.title' => function (Topic $topic) {
                return $topic->title;
            },
            'topic.creator.display_name' => function (Topic $topic) {
                return $topic->creator->display_name;
            },
            'topic.url' => function (Topic $topic) {
                return UrlParser::parse($topic, setting('support_topic_url_variabled'));
            }
        ];
    }
}

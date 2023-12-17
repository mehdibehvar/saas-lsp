<?php

namespace App\Modules\Support\Services\Notifier\Contracts;

use App\Core\General\Utilities\UrlParser;
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\NotificationService\NotificationService;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notifier\NotificationOptions;
use Carbon\Carbon;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use RuntimeException;

abstract class BaseHandler
{
    protected NotificationOptions $options;

    public function __construct(protected Topic $topic)
    {
        $this->options = new NotificationOptions($this->keyOption);
    }

    abstract public function send(): bool;

    protected function sendDelayedNotification(User $user, Carbon $sendAt, Closure $condition)
    {
        $notificationHandler = $this;
        dispatch(function () use ($notificationHandler, $user, $condition) {
            $notificationHandler->topic->fresh();
            // Only if topic has not received a reply before.
            if ($condition($notificationHandler->topic)) {
                $notificationHandler->sendNotification($user);
            }
        })->delay($sendAt);
    }

    protected function sendNotification(?User $user): void
    {
        if (is_null($user)) {
            return;
        }
        foreach ($this->options->channels() as $channel) {
            $notificationChannel = NotificationChannel::from($channel);
            if ($notificationChannel->needsMobile() && !$user->hasMobile()) {
                continue;
            }
            if ($notificationChannel->isMail() && !$user->hasEmail()) {
                continue;
            }
            $templateNotification = $notificationChannel->getNotificationTemplate();
            $templateNotification->setMessages([
                config('app.locale') => $this->getMessage($notificationChannel)
            ]);
            $notificationDto = (new NotificationDto($templateNotification))
                ->setTitle($this->getNotifyTitle())
                ->setSubject($this->options->get('email_title', 'اطلاع رسانی'))
                ->setType($notificationChannel->getNotificationType()->name)
                ->setUsers([$user->id]);

            resolve(NotificationService::class)
                ->createNotification($notificationDto);
        }
    }

    /**
     * @throws RuntimeException
     */
    private function getMessage(NotificationChannel $channel): string
    {
        $message = match ($channel) {
            NotificationChannel::MAIL => $this->options->get('email_content'),
            NotificationChannel::SMS => $this->options->get('sms_content'),
            NotificationChannel::TELEGRAM, NotificationChannel::APP => throw new RuntimeException(
                'Invalid channel for Support notifier!'
            ),
        };

        if (is_null($message)) {
            throw new RuntimeException('The content message is empty!');
        }

        return $this->compileMessage($message);
    }

    private function getNotifyTitle(): string
    {
        return match ($this->keyOption) {
            'topics' => 'ایجاد تاپیک جدید',
            'other_reply' => 'رپلای جدید توسط دیگران',
            'owner_reply' => 'رپلای جدید توسط صاحب تاپیک',
            'reminder' => 'یادآوری',
        };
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

    protected function getMainTeacher(): ?User
    {
        if (
            $this->options->empty('send_to_teachers') ||
            (
                !$this->topic->entity instanceof Product &&
                !$this->topic->entity instanceof ProductItem
            )
        ) {
            return null;
        }

        /* @var Product $product */
        if ($this->topic->entity instanceof Product) {
            $product = $this->topic->entity;
        }else {
            $product = $this->topic->entity->product;
        }
        $teachers = $product->teachers;
        if (empty($teachers)) {
            return null;
        }
        $teacherId = $teachers[array_key_first($teachers)]['id'] ?? null;

        return User::query()->find($teacherId);
    }

    protected function getMentors(): Collection
    {
        $mentorCount = $this->options->get('mentor_count', 1);
        if (
            $this->options->empty('send_to_mentors') ||
            $mentorCount <= 0 ||
            (
                !$this->topic->entity instanceof Product &&
                !$this->topic->entity instanceof ProductItem
            )
        ) {
            return new Collection();
        }

        /* @var Product $product */
        if ($this->topic->entity instanceof Product) {
            $product = $this->topic->entity;
        }else {
            $product = $this->topic->entity->product;
        }
        $mentorIds = $product?->mentors;
        if (empty($mentorIds)) {
            return new Collection();
        }

        return User::query()
            ->whereIn('id', $mentorIds)
            ->withCount('replies')
            ->orderByDesc('replies_count')
            ->limit($mentorCount)
            ->get();
    }
}

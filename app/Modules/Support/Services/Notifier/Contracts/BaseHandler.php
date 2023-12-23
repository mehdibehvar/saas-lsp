<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Support\Services\Notifier\Contracts;

use App\Core\General\Utilities\UrlParser;
use App\Core\Notify\DTOs\NotificationDto;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\NotificationService\NotificationService;
use App\Core\Notify\Utilities\NotificationChecker;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notifier\NotificationOptions;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

abstract class BaseHandler
{
    protected NotificationOptions $options;

    public function __construct(
        protected Topic $topic
    ) {
        $this->options = new NotificationOptions($this->keyOption);
    }

    abstract public function send(): bool;

    public function getProduct(): ?Product
    {
        if ($this->topic->entity instanceof Product) {
            return $this->topic->entity;
        }

        return $this->topic->entity->product;
    }

    protected function sendDelayedNotification(User $user, Carbon $sendAt, \Closure $condition): void
    {
        $notificationHandler = $this;
        dispatch(static function () use ($notificationHandler, $user, $condition): void {
            $notificationHandler->topic->fresh();
            // Only if topic has not received a reply before.
            if ($condition($notificationHandler->topic)) {
                $notificationHandler->createNotifications($user);
            }
        })->delay($sendAt);
    }

    protected function createNotifications(?User $user): void
    {
        if ($user === null) {
            return;
        }
        foreach ($this->options->channels() as $channel) {
            $notificationChannel = NotificationChannel::from($channel);
            if (! NotificationChecker::isPossibleToSendNotification($notificationChannel, $user)) {
                continue;
            }
            $this->createNotification($notificationChannel, $user);
        }
    }

    protected function getMainTeacher(): ?User
    {
        if (! $this->needSendNotifyForMainTeacher()) {
            return null;
        }

        $product = $this->getProduct();
        $teachers = $product->teachers ?? null;
        if (empty($teachers)) {
            return null;
        }
        $teacherId = $teachers[array_key_first($teachers)]['id'] ?? null;

        return User::query()->find($teacherId);
    }

    protected function getMentors(): Collection
    {
        $mentorCount = $this->options->get('mentor_count', 1);
        if (! $this->needSendNotifyForMentors($mentorCount)) {
            return new Collection();
        }

        $product = $this->getProduct();
        $mentorIds = $product->mentors ?? null;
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

    private function createNotification(NotificationChannel $notificationChannel, User $user): void
    {
        $templateNotification = $notificationChannel->getNotificationTemplate();
        $templateNotification->setMessages([
            config('app.locale') => $this->getMessage($notificationChannel),
        ]);
        $notificationDto = (new NotificationDto($templateNotification))
            ->setTitle($this->getNotifyTitle())
            ->setSubject($this->options->get('email_title', 'اطلاع رسانی'))
            ->setType($notificationChannel->getNotificationType()->name)
            ->setUsers([$user->id]);

        resolve(NotificationService::class)
            ->createNotification($notificationDto);
    }

    private function needSendNotifyForMentors(mixed $mentorCount): bool
    {
        if ($this->options->empty('send_to_mentors')) {
            return false;
        }

        if ($mentorCount <= 0) {
            return false;
        }

        return $this->topic->entity instanceof Product
            || $this->topic->entity instanceof ProductItem;
    }

    private function needSendNotifyForMainTeacher(): bool
    {
        return ! $this->options->empty('send_to_teachers')
            && ($this->topic->entity instanceof Product || $this->topic->entity instanceof ProductItem);
    }

    /**
     * @throws \RuntimeException
     */
    private function getMessage(NotificationChannel $channel): string
    {
        $message = match ($channel) {
            NotificationChannel::MAIL => $this->options->get('email_content'),
            NotificationChannel::SMS => $this->options->get('sms_content'),
            NotificationChannel::TELEGRAM, NotificationChannel::APP => throw new \RuntimeException(
                'Invalid channel for Support notifier!'
            ),
        };

        if ($message === null) {
            throw new \RuntimeException('The content message is empty!');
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
            if (! \is_callable($callback)) {
                continue;
            }
            $message = str_replace("#{$key}#", (string) $callback($this->topic), $message);
        }

        return $message;
    }

    private function customVariables(): array
    {
        return [
            'topic.title' => static function (Topic $topic) {
                return $topic->title;
            },
            'topic.creator.display_name' => static function (Topic $topic) {
                return $topic->creator->display_name;
            },
            'topic.url' => static function (Topic $topic) {
                return UrlParser::parse($topic, setting('support_topic_url_variabled'));
            },
        ];
    }
}

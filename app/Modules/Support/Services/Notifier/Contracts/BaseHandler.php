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

use App\Core\General\Utilities\TextVariableInjector;
use App\Core\General\Utilities\UrlParser;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationData;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\Enums\NotificationType;
use App\Core\Notify\Enums\TimingType;
use App\Core\Notify\Services\Notification\NotificationCreator;
use App\Core\Notify\Utilities\NotificationChannelChecker;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notifier\NotificationOptions;
use Carbon\Carbon;
use Closure;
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

    public function getSmsMessage(): string
    {
        return TextVariableInjector::inject(
            $this->customVariables(),
            $this->topic,
            (string)$this->options->get('sms_content')
        );
    }

    public function getEmailMessage(): string
    {
        return TextVariableInjector::inject(
            $this->customVariables(),
            $this->topic,
            (string)$this->options->get('email_content')
        );
    }

    public function parseSubject(): string
    {
        return TextVariableInjector::inject(
            $this->customVariables(),
            $this->topic,
            (string)$this->options->get('email_title', 'اطلاع رسانی')
        );
    }

    public function getProduct(): ?Product
    {
        if ($this->topic->entity instanceof Product) {
            return $this->topic->entity;
        }

        return $this->topic->entity->product;
    }

    protected function sendDelayedNotification(User $user, Carbon $sendAt, Closure $condition): void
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

    protected function createNotifications(?User $user = null, ?Carbon $sendAt = null): void
    {
        if ($user === null) {
            return;
        }
        $inputs = [
            'user_id' => $user->id,
            'email' => $user->email,
            'mobile' => $user->mobile,
            'username' => $user->username,
            'full_name' => $user->full_name,
        ];
        $channels = $this->options->channels();
        $content = (new NotificationContent($channels, $this->getNotificationTitle()))
            ->setSubject($this->parseSubject());
        if (NotificationChannelChecker::canSmsBeSent($inputs, $channels)) {
            $content->setSmsContent($this->getSmsMessage());
        }
        if (NotificationChannelChecker::canEmailBeSent($inputs, $channels)) {
            $content->setMailContent($this->getEmailMessage());
        }

        $recipient = new NotificationRecipientDto($content, $inputs);
        $notificationData = (new NotificationData($content, [$recipient], NotificationType::Support))
            ->setTiming(NotificationTiming::resolved(TimingType::SpecialDate, $sendAt));
        resolve(NotificationCreator::class)
            ->handle($notificationData);
    }

    protected function getMainTeacher(): ?User
    {
        if (!$this->ifNeedSendNotificationForMainTeacher()) {
            return null;
        }
        $product = $this->getProduct();

        return $product->mainTeacherFaculty()->first();
    }

    protected function getMentors(): Collection
    {
        $mentorCount = $this->options->get('mentor_count', 1);
        if (!$this->ifNeedSendNotificationForMentors($mentorCount)) {
            return new Collection();
        }
        $product = $this->getProduct();

        return $product->mentorFaculty()
            ->withCount('replies')
            ->orderByDesc('replies_count')
            ->limit($mentorCount)
            ->get();
    }

    private function ifNeedSendNotificationForMentors(mixed $mentorCount): bool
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

    private function ifNeedSendNotificationForMainTeacher(): bool
    {
        return !$this->options->empty('send_to_teachers')
            && ($this->topic->entity instanceof Product || $this->topic->entity instanceof ProductItem);
    }

    private function getNotificationTitle(): string
    {
        return match ($this->keyOption) {
            'topics' => 'ایجاد تاپیک جدید',
            'other_reply' => 'رپلای جدید توسط دیگران',
            'owner_reply' => 'رپلای جدید توسط صاحب تاپیک',
            'reminder' => 'یادآوری',
        };
    }

    private function customVariables(): array
    {
        return [
            '#topic.title#' => static function (Topic $topic) {
                return $topic->title;
            },
            '#topic.creator.display_name#' => static function (Topic $topic) {
                return $topic->creator->display_name;
            },
            '#topic.url#' => static function (Topic $topic) {
                return UrlParser::parse($topic, setting('support_topic_url_variabled'));
            },
        ];
    }
}

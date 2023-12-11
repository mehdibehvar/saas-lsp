<?php

namespace App\Modules\Support\Services\Notification\Contracts;

use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Services\Notification\NotificationOptions;
use App\Modules\Support\Services\Notification\SupportNotification;
use Carbon\Carbon;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;

abstract class BaseHandler
{
    protected NotificationOptions $options;

    public function __construct(protected readonly Topic $topic)
    {
        $this->options = new NotificationOptions($this->keyOption);
    }

    abstract public function send(): bool;

    protected function sendNotification(?User $user): void
    {
        if (!is_null($user)) {
            Notification::send($user, new SupportNotification($this->topic, $this->options));
        }
    }

    protected function sendDelayedNotification(User $user, Carbon $sendAt, Closure $condition)
    {
        $topic = $this->topic;
        $options = $this->options;
        dispatch(function () use ($topic, $user, $options, $sendAt, $condition) {
            $topic->fresh();
            // Only if topic has not received a reply before.
            if ($condition($topic)) {
                Notification::sendNow($user, new SupportNotification($topic, $options));
            }
        })->delay($sendAt);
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

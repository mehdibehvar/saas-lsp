<?php

namespace App\Modules\Support\Contracts;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

abstract class SupportNotificationHandler
{
    protected array $options;

    public function __construct()
    {
        $this->options = json_decode(setting('support_notifications', "[]"), true);
    }

    protected function getOptions(): array
    {
        return $this->options;
    }

    protected function existsTopicOptions(): bool
    {
        return !empty($this->options['topics']) &&
            (!empty($this->options['topics']['sms']) || !empty($this->options['topics']['email']));
    }

    protected function getTopicOptions(): array
    {
        return $this->options['topics'] ?? [];
    }

    protected function existsOwnerReplyOptions(): bool
    {
        return !empty($this->options['owner_reply']) &&
            (!empty($this->options['owner_reply']['sms']) || !empty($this->options['owner_reply']['email']));
    }

    protected function getOwnerReplyOptions(): array
    {
        return $this->options['owner_reply'] ?? [];
    }

    protected function existsOtherReplyOptions(): bool
    {
        return !empty($this->options['other_reply']) &&
            (!empty($this->options['other_reply']['sms']) || !empty($this->options['other_reply']['email']));
    }

    protected function getOtherReplyOptions(): array
    {
        return $this->options['other_reply'] ?? [];
    }

    protected function existsReminderTopicOptions(): bool
    {
        return !empty($this->options['reminder']) &&
            (!empty($this->options['reminder']['sms']) || !empty($this->options['reminder']['email']));
    }

    protected function getReminderTopicOptions(): array
    {
        return $this->options['reminder'] ?? [];
    }

    protected function getMainTeacher(Topic $topic, bool $doesItNeedSendToTeachers): ?User
    {
        if (!$doesItNeedSendToTeachers || $topic->entity_type != (new Product)->getMorphClass()) {
            return null;
        }

        /* @var Product $product */
        $product = $topic->entity;

        return $product->mainTeacher(true);
    }

    protected function getMentors(Topic $topic, int $mentorCount, bool $doesItNeedSendToMentors): Collection
    {
        if ($doesItNeedSendToMentors || $mentorCount <= 0 || $topic->entity_type != (new Product)->getMorphClass()) {
            return new Collection();
        }

        /* @var Product $product */
        $product = $topic->entity;
        $mentorIds = $product->mentors;

        return User::query()
            ->whereIn('id', $mentorIds)
            ->withCount('replies')
            ->orderByDesc('replies_count')
            ->limit($mentorCount)
            ->get();
    }
}

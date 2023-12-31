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

namespace App\Modules\Support\Events;

use App\Core\Access\Entities\Role;
use App\Core\User\Entities\User;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;

class ReplyCreated extends SupportEvent
{
    public function __construct(
        public Topic $topic,
        public Reply $reply,
        public User $user
    ) {
    }

    public static function toPersian(): string
    {
        return 'ایجاد رپلای پشتیبانی جدید';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function conditions(): array
    {
        return [
            'topic_creator_be_rated' => [
                'label' => 'به پاسخ های صاحب تاپیک امتیاز داده شود؟',
                'input_type' => 'select',
                'choices' => [
                    'false' => 'خیر',
                    'true' => 'بله',
                ],
                'callback' => static function (self $event, array $conditions) {
                    $topicCreatorBeRated = $conditions['topic_creator_be_rated'] === 'true';

                    return $topicCreatorBeRated || $event->reply->topic->creator_id !== $event->reply->replier_id;
                },
            ],
            'user_role' => [
                'label' => 'فقط برای نقش کاربری',
                'input_type' => 'select',
                'choices' => Role::query()->pluck('name_fa', 'name_en')->toArray(),
                'callback' => static function (self $event, array $conditions) {
                    return $event->user->hasRole($conditions['user_role']);
                },
            ],
        ];
    }
}

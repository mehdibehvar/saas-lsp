<?php

namespace App\Modules\Support\Events;

use App\Core\Access\Entities\Role;
use App\Modules\Gamification\Contract\GamificationEvent;
use Illuminate\Queue\SerializesModels;
use App\Modules\Support\Entities\Reply;
use App\Core\User\Entities\User;

class TopicVerified implements GamificationEvent
{
    use SerializesModels;

    public function __construct(public Reply $reply, public User $replier)
    {
    }

    public static function toPersian(): string
    {
        return 'حل شدن تاپیک پشتیبانی';
    }

    public static function entityVarName(): string
    {
        return 'reply';
    }

    public static function requiredConditions(): array
    {
        return [
            'solved_in_max_minutes' => [
                'label' => 'حداکثر در X دقیقه حل شده باشد',
                'input_type' => 'number',
                'callback' => function (self $event, $maxMinutes) {
                    return $event->reply->replied_at <= $event->reply->topic->created_at->addHours($maxMinutes);
                },
            ],
            'role' => [
                'label' => 'برای نقش کاربری خاص',
                'input_type' => 'select',
                'choices' => Role::query()->pluck('name_fa', 'name_en')->toArray(),
                'callback' => function (self $event, $role) {
                    return in_array($role, $event->user->roles);
                },
            ]
        ];
    }
}

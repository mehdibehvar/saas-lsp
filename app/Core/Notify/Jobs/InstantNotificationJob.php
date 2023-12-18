<?php

namespace App\Core\Notify\Jobs;

use App\Core\Notify\Notifications\InstantNotification;
use App\Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class InstantNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly array $userIds,
                                private readonly array $notificationMessage){}

    public function handle()
    {
        foreach ($this->userIds as $userId) {
            $user = User::find($userId);
            Notification::send($user, new InstantNotification($this->notificationMessage));
        }
    }
}

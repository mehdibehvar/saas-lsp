<?php

namespace App\Core\BPMS\Shared\Jobs;

use App\Core\General\Services\Notification\Facades\NotificationService;
use App\Core\General\Services\Notification\NotificationServiceType;
use App\Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(private User $user, private Notification $notification, private ?string $content = null)
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        NotificationService::setNotificationType(NotificationServiceType::Email)
            ->send($this->user, $this->notification);
    }
}

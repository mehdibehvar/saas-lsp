<?php

namespace Modules\BPM\Jobs;

use App\Core\NotificationTemplate\Entities\NotificationTemplate;
use App\Services\Facades\NotificationService;
use App\Services\Notification\NotificationServiceType;
use Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\BPM\Entities\Task;

//implements ShouldQueue
class SendSms
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(private User $user, private NotificationTemplate $notificationTemplate, private ?string $content = null)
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
        NotificationService::setNotificationType(NotificationServiceType::Sms)
            ->send($this->user,);
    }
}

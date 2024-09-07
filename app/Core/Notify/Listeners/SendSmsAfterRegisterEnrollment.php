<?php

namespace App\Core\Notify\Listeners;

use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationRecipientDto;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsAfterRegisterEnrollment implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(EnrollmentRegistered $event): void
    {
        if (empty($event->user->mobile) || ! $event->enrollment->entity instanceof Product) {
            return;
        }

        $channel = NotificationChannel::SMS;
        $inputs = [$channel->value => $event->user->mobile];
        $content = new NotificationContent(
            [$channel->value],
            'اطلاعیه ثبت نام در دوره آموزشی'
        );
        $content = $content->setSmsContent(
            trans(
                'Notification::messages.sms_message_for_register_enrollment',
                [
                    'product' => $event->enrollment->entity->title,
                    'domain' => $this->getDomain(),
                ]
            )
        );
        $notifyData = (new NotificationRecipientDto($content, $inputs));
        AnonymousNotification::send($notifyData);
    }

    private function getDomain(): string
    {
        $domain = setting('client_url');
        if (empty($domain)) {
            return '';
        }

        if (filter_var($domain, FILTER_VALIDATE_URL) === false) {
            return '';
        }

        return parse_url($domain, PHP_URL_HOST);
    }
}

<?php

namespace App\Modules\Marketing\UtmLog\Listeners;

use App\Core\Comment\Events\CommentCreated;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\Marketing\UtmLog\DTOs\UtmLogData;
use App\Modules\Marketing\UtmLog\Entities\UtmLog;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use Illuminate\Support\Facades\Cookie;

class RegisterUtmLogs
{
    /*
     * Actions:
     * Create cart
     * payment paid
     * TODO: register lied
     * product enrollment
     * course enrollment
     * create comment
     * ---------------------
     * Entity types:
     * users
     * salesflow_carts
     * lms_enrollments
     * salesflow_payments
     * core_comments
     */
    public function handle($event): void
    {
        $utm = Cookie::get('utm_log_data');
        if (!$utm) {
            return;
        }
        $utm = json_decode($utm, true);
        if (!$this->isValidEvent($event)) {
            return;
        }
        $utmData = (new UtmLogData($this->getEntity($event)))
            ->setIp(request()->ip())
            ->setUserId($event->user->id)
            ->setMedium($utm['medium'] ?? null)
            ->setDevice($utm['device'] ?? null)
            ->setSource($utm['source'] ?? null)
            ->setCampaign($utm['campaign'] ?? null);

        $utmLog = new UtmLog;
        $utmLog->prepareUtmLog($utmData);
        $utmLog->save();
    }

    private function isValidEvent($event)
    {
        return in_array(get_class($event), [
            CartCreated::class,
            PaymentPaid::class,
            EnrolledLMSProduct::class,
            EnrolledHLMSCourse::class,
            CommentCreated::class,
        ]);
    }

    private function getEntity($event)
    {
        return match (get_class($event)) {
            CartCreated::class => $event->cart,
            PaymentPaid::class => $event->payment,
            EnrolledLMSProduct::class => $event->product,
            EnrolledHLMSCourse::class => $event->course,
            CommentCreated::class => $event->comment,
        };
    }
}

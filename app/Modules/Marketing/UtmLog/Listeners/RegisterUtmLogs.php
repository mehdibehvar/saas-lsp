<?php

namespace App\Modules\Marketing\UtmLog\Listeners;

use App\Core\Comment\Events\CommentCreated;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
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
    public function handle(BusinessEvent $event): void
    {
        $utm = Cookie::get(config('utmLog.utm_log_cookie_name'));
        if (!$utm) {
            return;
        }
        $utm = json_decode($utm, true);
        if (empty($utm)) {
            return;
        }
        if (!$this->isValidEvent($event)) {
            return;
        }
        $utmData = (new UtmLogData(BusinessEventUtil::getEntity($event)))
            ->setIp(request()->ip())
            ->setUserId($event->user->id)
            ->setMedium($utm['medium'] ?? null)
            ->setDevice($utm['device'] ?? null)
            ->setSource($utm['source'] ?? '')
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
}

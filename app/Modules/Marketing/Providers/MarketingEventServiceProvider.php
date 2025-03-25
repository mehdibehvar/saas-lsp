<?php

namespace App\Modules\Marketing\Providers;

use App\Core\BPMS\Events\CreatedTask;
use App\Core\Comment\Events\CommentCreated;
use App\Core\User\Events\UserRegistered;
use App\Modules\HLMS\Events\EnrolledHLMSCourse;
//use App\Modules\LMS\Product\Events\EnrolledLMSProduct;
use App\Modules\LMS\Product\Events\EnrolledProduct;
use App\Modules\Marketing\BannerPosition\Entities\BannerPositionSlides;
use App\Modules\Marketing\BannerPosition\Observers\BannerPositionSlideObserver;
use App\Modules\Marketing\Campaign\Events\CampaignUpdated;
use App\Modules\Marketing\Campaign\Listeners\UpdateCampaignShortLinks;
use App\Modules\Marketing\UtmLog\Listeners\RegisterUtmLogs;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Payment\Events\PaymentPaid;
use App\Providers\EventServiceProvider as BaseEventServiceProvider;

class MarketingEventServiceProvider extends BaseEventServiceProvider
{
    protected $listen = [
        CartCreated::class => [RegisterUtmLogs::class],
        PaymentPaid::class => [RegisterUtmLogs::class],
//        EnrolledLMSProduct::class => [RegisterUtmLogs::class],
        EnrolledProduct::class => [RegisterUtmLogs::class],
        EnrolledHLMSCourse::class => [RegisterUtmLogs::class],
        CommentCreated::class => [RegisterUtmLogs::class],
        UserRegistered::class => [RegisterUtmLogs::class],
        CreatedTask::class => [RegisterUtmLogs::class],
        CampaignUpdated::class => [UpdateCampaignShortLinks::class],
    ];

    protected $observers =[
        BannerPositionSlides::class =>[
            BannerPositionSlideObserver::class
        ],
    ];
}

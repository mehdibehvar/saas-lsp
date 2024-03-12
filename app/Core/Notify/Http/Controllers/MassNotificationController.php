<?php

declare(strict_types = 1);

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

namespace App\Core\Notify\Http\Controllers;

use App\Core\General\Services\CustomSelect\EnumSelectors;
use App\Core\General\Services\CustomSelect\SelectOptions;
use App\Core\General\Services\CustomSelect\Selectors\UserOfTheLastSevenDays;
use App\Core\General\Services\CustomSelect\Selectors\UserOfTheLastThirtyDays;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\DTOs\AnonymousNotification as AnonymousNotificationDto;
use App\Core\Notify\DTOs\MassNotificationData;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\DTOs\RejectFor;
use App\Core\Notify\DTOs\SendToDto;
use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Transformers\MassNotificationTransformer;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Http\Transformers\MassJsonTransformer;
use App\Core\Notify\Services\MassNotification\Exceptions\MassException;
use App\Core\Notify\Services\MassNotification\MassNotificationService;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Validators\MassNotificationValidator;
use App\Core\Notify\Validators\TestMassNotificationValidator;
use App\Core\User\Facades\UserService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class MassNotificationController extends Controller
{
    public function add(Request $request)
    {
        $currentUser = UserService::user();
        $massNotifications = MassNotification::query()
            ->with(['creator', 'notification', 'notification.notifiers', 'notification.items'])
            ->paginate((int) $request->get('p', config('pagination.default_per_page')));
        $massNotifications = MassNotificationTransformer::collection($request, $massNotifications);

        return WebResponse::view(
            'modules.core.mass-notification.form',
            compact('massNotifications', 'currentUser')
        );
    }

    public function editForm(Request $request, MassNotificationModel $massNotification)
    {
        $currentUser = UserService::user();
        $notificationContent = NotificationContentTransformer::make($request, $massNotification->notification);
        $massNotification = MassNotificationTransformer::make($request, $massNotification);
        $sendTo = MassJsonTransformer::make($request, (object)$massNotification->send_to);
        $rejectFor = MassJsonTransformer::make($request, (object)$massNotification->reject_for);
        $notification = $massNotification->notification;
        $html = WebResponse::viewRender(
            'modules.core.mass-notification.partials.section-form',
            compact(
                'notificationContent',
                'massNotification',
                'notification',
                'currentUser',
                'sendTo',
                'rejectFor'
            )
        );

        return JsonResponse::success('', compact('html'));
    }

    public function createOrUpdate(Request $request, MassNotificationModel $massNotification)
    {

        $validator = MassNotificationValidator::validateOrFail($request->all());
        $content   = (new NotificationContent($validator->get('channels'), $validator->get('title')))
            ->setSubject($validator->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validator->get('payload')['mail_theme'] ?? null)
            ->setMailContent($validator->get('content_mail'))
            ->setSmsContent($validator->get('content_sms'))
            ->setAppContent($validator->get('content_app'))
            ->setTelegramContent($validator->get('content_telegram'))
            ->setWithDuplicateUsers($validator->get('with_duplicate_users'))
        ;

        if (!empty($validator->get('send_at_date'))) {
            $sendAt = Carbon::parse($validator->get('send_at_date') . ' ' . $validator->get('send_at_hour'));
        }
        $timing = NotificationTiming::resolved(
            $validator->get('timing_type'),
            $sendAt ?? now(),
            $validator->get('bundle_size'),
            $validator->get('bundle_delay'),
        );
        $sendTo = (new SendToDto)
            ->setBatches($validator->get('send_to_batches', []))
            ->setUserIds($validator->get('send_to_user_ids', []));
        $rejectFor = (new RejectFor)
            ->setBatches($validator->get('except_batches'))
            ->setUserIds($validator->get('except_user_ids'));
        $massNotificationData = (new MassNotificationData($sendTo))
            ->setRejectFor($rejectFor)
            ->setTiming($timing);

        try {
            (new MassNotificationService($massNotificationData, $content))
                ->handle($massNotification);
        } catch (MassException $e) {
            return JsonResponse::unprocessableEntity(
                $e->getMessage(),
                ['backUrl' => route('core.mass-notifications.add')]
            );
        }

        return JsonResponse::success(
            'نوتیفیکیشن ها با موفقیت ذخیره شدن و در صف ارسال قرار گرفتند.',
            ['backUrl' => route('core.mass-notifications.add')]
        );
    }

    public function testSend(Request $request)
    {
        $validator      = TestMassNotificationValidator::validateOrFail($request->all());

        $user           = UserService::user();

        $variables      = config('notification.variables');
        $contentMail    = !empty($validator->get('content_mail'))
            ? TextVariableInjector::inject($variables, $user, $validator->get('content_mail'))
            : null;
        $contentSms     = !empty($validator->get('content_sms'))
            ? TextVariableInjector::inject($variables, $user, $validator->get('content_sms'))
            : null;
        $content        = (new NotificationContent($validator->get('channels'), $validator->get('title')))
            ->setSubject($validator->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validator->get('payload')['mail_theme'] ?? null)
            ->setMailContent($contentMail)
            ->setSmsContent($contentSms)
        ;
        $inputs = [
            NotificationChannel::EMAIL->value => $validator->get('email'),
            NotificationChannel::SMS->value   => $validator->get('mobile'),
        ];

        AnonymousNotification::sendNow(
            new AnonymousNotificationDto($content, $inputs)
        );


        return JsonResponse::success(
            'اطلاعیه های تست با موفقیت ارسال شدند.',
            ['backUrl' => route('core.mass-notifications.add')]
        );
    }

    public function getForSelect(Request $request)
    {
        $perPage   = 5;
        $searchKey = $request->get('s');
        $data      = empty($searchKey) ? [
            UserOfTheLastSevenDays::$data,
            UserOfTheLastThirtyDays::$data,
        ] : [];
        $selectors = [
            // selector => prefix
            EnumSelectors::LmsProduct->value => 'دانشجویان دوره',
            EnumSelectors::ShopProduct->value => 'خریداران محصول',
            EnumSelectors::Hook->value => 'لیدهای قلاب',
            EnumSelectors::Role->value => 'کاربران با نقش',
            EnumSelectors::Position->value => 'کاربران با جایگاه',
        ];
        $data = array_merge(
            $data,
            (new SelectOptions($selectors, $perPage, $searchKey))->getOptions()
        );

        return JsonResponse::success('', compact('data'));
    }
}

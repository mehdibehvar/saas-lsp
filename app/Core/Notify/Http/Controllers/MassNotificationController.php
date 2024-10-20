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

namespace App\Core\Notify\Http\Controllers;

use App\Core\General\Services\CustomSelect\EnumSelectors;
use App\Core\General\Services\CustomSelect\SelectOptions;
use App\Core\General\Services\CustomSelect\Selectors\UserOfTheLastSevenDays;
use App\Core\General\Services\CustomSelect\Selectors\UserOfTheLastThirtyDays;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Notify\DTOs\MassNotificationData;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\DTOs\RecipientSelectorDto;
use App\Core\Notify\Entities\MassNotification;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Enums\TimingType;
use App\Core\Notify\Http\Transformers\MassJsonTransformer;
use App\Core\Notify\Http\Transformers\MassNotificationTransformer;
use App\Core\Notify\Http\Transformers\NotificationContentTransformer;
use App\Core\Notify\Services\MassNotification\Exceptions\MassException;
use App\Core\Notify\Services\MassNotification\MassNotificationService;
use App\Core\Notify\Utilities\NotificationVariables;
use App\Core\Notify\Validators\MassNotificationValidator;
use App\Core\Notify\Validators\TestMassNotificationValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class MassNotificationController extends Controller
{
    public function add(Request $request)
    {
        $currentUser = Auth::user();
        $massNotifications = MassNotification::query()
            ->with(['creator', 'notification', 'notification.recipients', 'notification.items'])
            ->latest()
            ->paginate((int) $request->get('p', config('pagination.default_per_page')));
        $massNotifications = MassNotificationTransformer::collection($request, $massNotifications);
        $notificationVariables = NotificationVariables::getAll();

        return WebResponse::view(
            'modules.core.notify.mass-notification.form',
            compact('massNotifications', 'currentUser', 'notificationVariables')
        );
    }

    public function editForm(Request $request, MassNotificationModel $massNotification)
    {
        $currentUser = Auth::user();
        $notificationContent = NotificationContentTransformer::make($request, $massNotification->notification);
        $massNotification = MassNotificationTransformer::make($request, $massNotification);
        $sendTo = MassJsonTransformer::make($request, (object)$massNotification->send_to);
        $rejectFor = MassJsonTransformer::make($request, (object)$massNotification->reject_for);
        $notification = $massNotification->notification;
        $notificationVariables = NotificationVariables::getAll();
        $html = WebResponse::viewRender(
            'modules.core.notify.mass-notification.partials.section-form',
            compact(
                'notificationContent',
                'massNotification',
                'notification',
                'currentUser',
                'sendTo',
                'rejectFor',
                'notificationVariables'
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
            ->setTelegramContent($validator->get('content_telegram'));

        if (!empty($validator->get('send_at_date'))) {
            $sendAt = Carbon::parse($validator->get('send_at_date') . ' ' . $validator->get('send_at_hour'));
        }
        $timing = NotificationTiming::resolved(
            $validator->get('timing_type'),
            $sendAt ?? now(),
            $validator->get('bundle_size'),
            $validator->get('bundle_delay'),
        );
        $sendTo = (new RecipientSelectorDto())
            ->setBatches($validator->get('send_to_batches', []))
            ->setUserIds($validator->get('send_to_user_ids', []));
        $rejectFor = (new RecipientSelectorDto())
            ->setBatches($validator->get('except_batches', []))
            ->setUserIds($validator->get('except_user_ids', []));
        $massNotificationData = (new MassNotificationData($sendTo))
            ->setRejectFor($rejectFor)
            ->setTiming($timing);

        try {
            $massNotification = (new MassNotificationService($massNotificationData, $content))
                ->handle($massNotification, empty($validator->get('with_duplicate_users')));
        } catch (MassException $e) {
            return JsonResponse::unprocessableEntity(
                $e->getMessage(),
                ['backUrl' => route('core.mass-notifications.add')]
            );
        }

        // Use unique id in ckeditor for media files
        if ($validator->get('unique_id')) {
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(
                new AssignMediaToModelDTO(
                    uniqueId: $validator->get('unique_id'),
                    entityId: $massNotification->id,
                    entityType: $massNotification->getMorphClass()
                )
            );
        }

        return JsonResponse::success(
            'نوتیفیکیشن ها با موفقیت ذخیره شدن و در صف ارسال قرار گرفتند.',
            ['backUrl' => route('core.mass-notifications.add')]
        );
    }

    public function testSend(Request $request, MassNotificationModel $massNotification)
    {
        $validator      = TestMassNotificationValidator::validateOrFail($request->all());
        $content        = (new NotificationContent($validator->get('channels'), $validator->get('title')))
            ->setSubject($validator->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validator->get('payload')['mail_theme'] ?? null)
            ->setMailContent($validator->get('content_mail'))
            ->setSmsContent($validator->get('content_sms'))
        ;
        $timing = NotificationTiming::resolved(TimingType::Now);
        $sendTo = (new RecipientSelectorDto());
        if (!empty($email = $validator->get('email'))) {
            $sendTo->setEmails([$email]);
        }
        if (!empty($mobile = $validator->get('mobile'))) {
            $sendTo->setMobiles([$mobile]);
        }
        $massNotificationData = (new MassNotificationData($sendTo))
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
            'اطلاعیه تست با موفقیت ارسال شد.',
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

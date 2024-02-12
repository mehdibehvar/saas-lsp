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
use App\Core\General\Services\CustomSelect\SelectorManager;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\TextVariableInjector;
use App\Core\Notify\DTOs\AnonymousNotification as AnonymousNotificationDto;
use App\Core\Notify\DTOs\MassNotificationData;
use App\Core\Notify\DTOs\NotificationContent;
use App\Core\Notify\DTOs\NotificationTiming;
use App\Core\Notify\DTOs\RejectFor;
use App\Core\Notify\DTOs\SendToDto;
use App\Core\Notify\Entities\MassNotification as MassNotificationModel;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\Channel;
use App\Core\Notify\Enums\EmailTheme;
use App\Core\Notify\Enums\Type;
use App\Core\Notify\Http\Transformers\NotificationTransformer;
use App\Core\Notify\Services\MassNotification\Exceptions\MassException;
use App\Core\Notify\Services\MassNotification\MassNotificationService;
use App\Core\Notify\Services\Notification\AnonymousNotification;
use App\Core\Notify\Validators\MassNotificationValidator;
use App\Core\Notify\Validators\TestMassNotificationValidator;
use App\Core\User\Facades\UserService;
use App\Transformers\EnumTransformer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MassNotificationController extends Controller
{
    public function add(Request $request)
    {
        $currentUser = UserService::user();
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(Channel::activeChannels())
            ->toArray()
        ;
        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray()
        ;
        $notifications = Notification::query()
            ->where('type', '=', Type::Mass)
            ->with(['notifiers', 'items'])
            ->paginate((int) $request->get('p', config('pagination.default_per_page')))
        ;
        $notifications = NotificationTransformer::collection($request, $notifications);

        return WebResponse::view(
            'modules.core.instant-notification.form',
            compact('notificationChannels', 'mailThemes', 'notifications', 'currentUser')
        );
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
        ;

        if (!empty($validator->get('send_at_date'))) {
            $sendAt = Carbon::parse($validator->get('send_at_date') . ' ' . $validator->get('send_at_hour'));
        }
        $timing = NotificationTiming::resolved(
            $validator->get('timing_type'),
            $validator->get('bundle_size'),
            $validator->get('bundle_delay'),
            $sendAt ?? now()
        );
        $massNotificationData = (new MassNotificationData(
            new SendToDto($validator->get('send_to_batches', []), $validator->get('send_to_user_ids', [])),
            new RejectFor($validator->get('except_batches'), $validator->get('except_user_ids')),
            $timing
        ));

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
            Channel::EMAIL->value => $validator->get('email'),
            Channel::SMS->value   => $validator->get('mobile'),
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
            [
                'key'   => 'users_of_the_last_seven_days',
                'value' => 'کاربران هفت روز اخیر',
            ],
            [
                'key'   => 'users_of_the_last_thirty_days',
                'value' => 'کاربران سی روز اخیر',
            ],
        ] : [];
        $selectors = [
            // prefix => selector
            'دانشجویان دوره'    => EnumSelectors::LmsProduct,
            'خریداران محصول'    => EnumSelectors::ShopProduct,
            'لیدهای قلاب'       => EnumSelectors::Hook,
            'کاربران با نقش'    => EnumSelectors::Role,
            'کاربران با جایگاه' => EnumSelectors::Position,
        ];
        $data = array_merge(
            $data,
            (new SelectorManager($selectors, $perPage, $searchKey))->getSelectors()
        );

        return JsonResponse::success('', compact('data'));
    }
}

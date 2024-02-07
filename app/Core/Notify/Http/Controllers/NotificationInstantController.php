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
use App\Core\Notify\DTOs\AnonymousNotificationDto;
use App\Core\Notify\DTOs\EmailTheme;
use App\Core\Notify\Entities\Notification;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Http\Transformers\NotificationTransformer;
use App\Core\Notify\Services\InstantNotify\DTOs\BundleDto;
use App\Core\Notify\Services\InstantNotify\DTOs\ContentDto;
use App\Core\Notify\Services\InstantNotify\DTOs\ExceptDto;
use App\Core\Notify\Services\InstantNotify\DTOs\SendToDto;
use App\Core\Notify\Services\InstantNotify\DTOs\TimingDto;
use App\Core\Notify\Services\InstantNotify\InstantNotify;
use App\Core\Notify\Services\InstantNotify\TimingType;
use App\Core\Notify\Services\InstantNotify\UserFinder;
use App\Core\Notify\Services\Notifications\AnonymousNotification;
use App\Core\Notify\Validators\NotificationInstantValidator;
use App\Core\Notify\Validators\TestNotificationInstantValidator;
use App\Core\User\Facades\UserService;
use App\Transformers\EnumTransformer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationInstantController extends Controller
{
    public function add(Request $request)
    {
        $currentUser = UserService::user();
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::activeChannels())
            ->toArray()
        ;
        $mailThemes = (new EnumTransformer($request))
            ->transformMany(EmailTheme::cases())
            ->toArray()
        ;
        $notifications = Notification::query()
            ->has('notifier', '>=', 2)
            ->with('notifiers')
            ->paginate((int) $request->get('p', config('pagination.default_per_page')))
        ;
        $notifications = NotificationTransformer::collection($request, $notifications);

        return WebResponse::view(
            'modules.core.instant-notification.form',
            compact('notificationChannels', 'mailThemes', 'notifications', 'currentUser')
        );
    }

    public function send(Request $request)
    {
        $validator = NotificationInstantValidator::validateOrFail($request->all());
        $content   = (new ContentDto(
            $validator->get('channels'),
            $validator->get('title'),
        ))
            ->setMailTitle($validator->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validator->get('payload')['mail_theme'] ?? null)
            ->setMailContent($validator->get('content_mail'))
            ->setSmsContent($validator->get('content_sms'))
            ->setAppContent($validator->get('content_app'))
            ->setTelegramContent($validator->get('content_telegram'))
        ;

        $sendTo = new SendToDto(
            $validator->get('send_to_batches'),
            $validator->get('send_to_user_ids'),
        );

        $except = new ExceptDto(
            $validator->get('except_batches'),
            $validator->get('except_user_ids'),
        );

        $timingType = TimingType::from($validator->get('timing_type'));
        $timing     = new TimingDto(
            $timingType,
            new BundleDto($validator->get('bundle_size'), $validator->get('bundle_delay'))
        );
        if ($timingType->isSpecialDate()) {
            $timing->setSendAt(
                Carbon::parse($validator->get('send_at_date') . $validator->get('send_at_hour'))
            );
        }

        $userIds = (new UserFinder($sendTo, $except))->getUserIds();
        if(0 === count($userIds)) {
            return JsonResponse::unprocessableEntity(
                'متاسفانه کاربری برای دریافت اطلاعیه یافت نشد!',
                ['backUrl' => route('core.notification-instant.add')]
            );
        }
        if (null !== $validator->get('with_duplicate_users')) {
            $userIds = array_unique($userIds);
        }
        (new InstantNotify($content, $timing, $userIds))->send();

        return JsonResponse::success(
            'نوتیفیکیشن ها با موفقیت ارسال شدند.',
            ['backUrl' => route('core.notification-instant.add')]
        );
    }

    public function testSend(Request $request)
    {
        $validator      = TestNotificationInstantValidator::validateOrFail($request->all());
        $user = UserService::user();
        $contentMail    = $validator->get('content_mail');
        $contentSms     = $validator->get('content_sms');
        $content        = (new ContentDto(
            $validator->get('channels'),
            $validator->get('title'),
        ))
            ->setMailTitle($validator->get('payload')['mail_title'] ?? null)
            ->setMailTheme($validator->get('payload')['mail_theme'] ?? null)
            ->setMailContent($contentMail)
            ->setSmsContent($contentSms)
            ->setAppContent($validator->get('content_app'))
            ->setTelegramContent($validator->get('content_telegram'))
        ;
        $inputs = [
            NotificationChannel::MAIL->value    => $validator->get('email'),
            NotificationChannel::SMS->value     => $validator->get('mobile'),
        ];
        $messages = $content->getMessages();
        foreach ($content->channels as $channel) {
            $notificationChannel = NotificationChannel::from($channel);
            if (!isset($messages[$channel])) {
                continue;
            }
            $templateNotification = $notificationChannel->getNotificationTemplate(
                $content->mailTheme
            );
            $templateNotification->setMessages([
                config('app.locale') => TextVariableInjector::inject(
                    config('notification.variables'),
                    $user,
                    $messages[$channel]
                ),
            ]);
            $notifyData = (new AnonymousNotificationDto($templateNotification, $inputs[$channel]))
                ->setType($notificationChannel->getNotificationType())
                ->setSubject($content->mailTitle ?? '')
            ;
            AnonymousNotification::sendNow($notifyData);
        }

        return JsonResponse::success(
            'اطلاعیه های تست با موفقیت ارسال شدند.',
            ['backUrl' => route('core.notification-instant.add')]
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

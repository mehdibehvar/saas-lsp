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

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Notify\DTOs\NotificationInstantDTO;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Services\InstantNotify\InstantNotify;
use App\Core\Notify\Validators\NotificationInstantValidator;
use App\Transformers\EnumTransformer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NotificationInstantController extends Controller
{
    public function add(Request $request)
    {
        $notificationChannels = (new EnumTransformer($request))
            ->transformMany(NotificationChannel::cases())
            ->toArray();

        return WebResponse::view(
            'modules.core.notification.instant-form',
            compact('notificationChannels')
        );
    }

    public function create(Request $request)
    {
        $validator    = NotificationInstantValidator::validateOrFail($request->all());
        $notification = (new NotificationInstantDTO(
            $request->get('type'),
            $validator->get('channels'),
            $validator->get('title'),
        ))
            ->setMailTitle($validator->get('payload')['mail_title'] ?? null)
            ->setMailContent($validator->get('content_mail'))
            ->setSmsContent($validator->get('content_sms'))
            ->setAppContent($validator->get('content_app'))
            ->setTelegramContent($validator->get('content_telegram'))
            ->setPositionIds($validator->get('position_ids'))
            ->setUserIds($validator->get('user_ids'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityIds($validator->get('ids'))
        ;

        (new InstantNotify($notification))
            ->handle()
        ;

        return JsonResponse::success('نوتیفیکیشن با موفقیت ذخیره شد.');
    }
}

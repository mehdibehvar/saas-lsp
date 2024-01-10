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

namespace App\Modules\Gamification\Gift\Http\Controllers;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Event\Entities\Event;
use App\Core\Platform\Event\Utilities\BusinessEventUtil;
use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Gift\Http\Filters\GiftUnlockConditionFilter;
use App\Modules\Gamification\Gift\Validators\GiftUnlockConditionValidator;
use Illuminate\Http\Request;

class GiftUnlockConditionsController
{
    public function list(Gift $gift, Request $request)
    {
        $unlockConditions = (new GiftUnlockConditionFilter($gift))
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);

        return WebResponse::view(
            'modules.gamification.gift.unlock-conditions',
            compact('gift', 'unlockConditions', 'events')
        );
    }

    public function edit(Gift $gift, GiftUnlockCondition $giftUnlockCondition)
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);
        $event  = $giftUnlockCondition->event;
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $conditions = BusinessEventUtil::getConditions($event);
        $columns    = $event->payload['columns'] ?? [];

        return WebResponse::view(
            'modules.gamification.gift.edit-unlock-conditions',
            compact('gift', 'event', 'events', 'conditions', 'columns', 'giftUnlockCondition')
        );
    }

    public function createOrUpdate(Gift $gift, GiftUnlockCondition $giftUnlockCondition, Request $request)
    {
        $validator = GiftUnlockConditionValidator::validateOrFail($request->all());
        $data      = $validator->only(['event', 'title', 'user_id_column', 'priority', 'expired_at', 'conditions']);

        $event = Event::query()->find($data['event']);
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $giftUnlockCondition->gift_id        = $gift->id;
        $giftUnlockCondition->event_id       = $event->id;
        $giftUnlockCondition->user_id_column = $data['user_id_column'];
        $giftUnlockCondition->priority       = $data['priority'];
        $giftUnlockCondition->title          = $data['title'];
        $giftUnlockCondition->expires_at     = $data['expired_at'];
        $giftUnlockCondition->condition      = BusinessEventUtil::getConditionProperties($event, $request->all());
        $giftUnlockCondition->save();

        return JsonResponse::success('شرایط مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(GiftUnlockCondition $giftUnlockCondition)
    {
        $giftUnlockCondition->delete();

        return JsonResponse::success('شرایط مورد نظر با موفقیت حذف شد.');
    }

    // TODO: refactor method updateForm.
    public function updateForm(Gift $gift, Request $request)
    {
        $events = BusinessEventUtil::getEvents(BusinessEvent::class);

        $event = Event::query()->find($request->get('event'));
        if (!BusinessEventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = BusinessEventUtil::getConditions($event);
        $columns    = $event->payload['columns'] ?? [];
        $html       = WebResponse::viewRender(
            'modules.gamification.gift.partials._unlock-condition-form',
            compact('gift', 'event', 'events', 'columns', 'conditions')
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}

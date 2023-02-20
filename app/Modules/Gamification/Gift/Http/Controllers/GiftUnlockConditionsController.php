<?php

namespace App\Modules\Gamification\Gift\Http\Controllers;

use App\Core\Event\Entities\Event;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Badge\Events\BadgeAssignedToTheUser;
use App\Modules\Gamification\Gift\Entities\Gift;
use App\Modules\Gamification\Gift\Http\Filters\GiftUnlockConditionFilter;
use App\Modules\Gamification\Gift\Validators\GiftUnlockConditionValidator;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Gamification\Gift\Entities\GiftUnlockCondition;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Events\UnitAssignedToTheUser;
use Illuminate\Http\Request;

class GiftUnlockConditionsController
{
    public function list(Gift $gift, Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $unlockConditions = (new GiftUnlockConditionFilter($gift))
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);
        $events = $this->getEvents();

        return WebResponse::appView(
            'module.gamification.gift.unlock-conditions',
            compact('gift', 'unlockConditions', 'events')
        );
    }

    public function edit(Gift $gift, GiftUnlockCondition $giftUnlockCondition)
    {
        $events = $this->getEvents();
        $event = $giftUnlockCondition->event;
        if (! $event || ! class_exists($event->event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $conditions = $event->event::requiredConditions();
        $columns = $event->payload['columns'] ?? [];

        return WebResponse::appView(
            'module.gamification.gift.edit-unlock-conditions',
            compact('gift', 'event', 'events', 'conditions', 'columns', 'giftUnlockCondition')
        );
    }

    public function createOrUpdate(Gift $gift, GiftUnlockCondition $giftUnlockCondition, Request $request)
    {
        $validator = GiftUnlockConditionValidator::validateOrFail($request->all());
        $data = $validator->only(['event', 'title', 'user_id_column', 'priority', 'conditions']);

        $event = Event::query()->find($data['event']);
        if (! $event || ! class_exists($event->event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $giftUnlockCondition->gift_id = $gift->id;
        $giftUnlockCondition->event_id = $event->id;
        $giftUnlockCondition->user_id_column = $data['user_id_column'];
        $giftUnlockCondition->priority = $data['priority'];
        $giftUnlockCondition->title = $data['title'];

        $unlockCondition = [];
        $conditions = $event->event::requiredConditions();
        foreach ($conditions as $key => $condition) {
            if (! ($value = $request->get($key))) {
                continue;
            }
            $unlockCondition[$key] = $value;
        }
        $giftUnlockCondition->condition = $unlockCondition;
        $giftUnlockCondition->save();

        return JsonResponse::success('شرایط مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Gift $gift, GiftUnlockCondition $giftUnlockCondition)
    {
        $giftUnlockCondition->delete();

        return JsonResponse::success('شرایط مورد نظر با موفقیت حذف شد.');
    }

    public function updateForm(Gift $gift, Request $request)
    {
        $events = $this->getEvents();

        $event = Event::query()->find($request->get('event'));
        if (! $event || ! class_exists($event->event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = $event->event::requiredConditions();
        $columns = $event->payload['columns'] ?? [];
        $html = WebResponse::appViewRender(
            'module.gamification.gift.partials._unlock-condition-form',
            compact('gift', 'event', 'events', 'columns', 'conditions')
        );

        return JsonResponse::success('', ['html' => $html]);
    }

    private function getEvents(): array
    {
        return Event::query()
            ->where('interface', '=', GamificationEvent::class)
            ->pluck('name_fa', 'id')
            ->toArray();
    }

}

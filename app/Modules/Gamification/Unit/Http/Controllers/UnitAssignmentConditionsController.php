<?php

namespace App\Modules\Gamification\Unit\Http\Controllers;

use App\Core\Event\Entities\Event;
use App\Core\Event\Utilities\EventUtil;
use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Unit\Http\Filters\UnitAssignmentConditionFilter;
use App\Modules\Gamification\Shared\Utilities\GamificationEventUtil;
use App\Modules\Gamification\Unit\Validators\UnitAssignmentConditionValidator;
use Illuminate\Http\Request;

class UnitAssignmentConditionsController
{
    public function list(Unit $unit, Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $assignmentConditions = (new UnitAssignmentConditionFilter($unit))
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);
        $events = EventUtil::getEvents(BusinessEvent::class);

        return WebResponse::appView(
            'module.gamification.unit.assignment-conditions',
            compact('unit', 'assignmentConditions', 'events')
        );
    }

    public function edit(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition)
    {
        $events = EventUtil::getEvents(BusinessEvent::class);
        $event = $unitAssignmentCondition->event;
        if (! EventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $conditions = GamificationEventUtil::getRequiredConditions($event);
        $columns = $event->payload['columns'] ?? [];

        return WebResponse::appView(
            'module.gamification.unit.edit-assignment-conditions',
            compact('unit', 'event', 'events', 'conditions', 'columns', 'unitAssignmentCondition')
        );
    }

    public function createOrUpdate(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition, Request $request)
    {
        $validator = UnitAssignmentConditionValidator::validateOrFail($request->all());
        $data = $validator->only(['event', 'user_id_column', 'count', 'priority', 'conditions']);

        $event = Event::query()->find($data['event']);
        if (! EventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $unitAssignmentCondition->unit_id = $unit->id;
        $unitAssignmentCondition->event_id = $event->id;
        $unitAssignmentCondition->user_id_column = $data['user_id_column'] ?? null;
        $unitAssignmentCondition->count = $data['count'] ?? null;
        $unitAssignmentCondition->priority = $data['priority'] ?? null;
        if (($antiAction = GamificationEventUtil::getAntiAction($event))) {
            $unitAssignmentCondition->condition = $antiAction;
        }else {
            $unitAssignmentCondition->condition = GamificationEventUtil::getConditionProperties($event, $request);
        }
        $unitAssignmentCondition->save();

        return JsonResponse::success('شرایط مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(UnitAssignmentCondition $unitAssignmentCondition)
    {
        $unitAssignmentCondition->delete();

        return JsonResponse::success('شرایط مورد نظر با موفقیت حذف شد.');
    }

    public function updateForm(Unit $unit, Request $request)
    {
        $events = EventUtil::getEvents(BusinessEvent::class);

        $event = Event::query()->find($request->get('event'));
        if (! EventUtil::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = GamificationEventUtil::getRequiredConditions($event);
        $columns = $event->payload['columns'] ?? [];
        $html = WebResponse::appViewRender(
            'module.gamification.unit.partials._assignment-condition-form',
            compact('unit', 'event', 'events', 'columns', 'conditions')
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}

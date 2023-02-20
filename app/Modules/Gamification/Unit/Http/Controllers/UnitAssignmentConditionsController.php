<?php

namespace App\Modules\Gamification\Unit\Http\Controllers;

use App\Core\Event\Entities\Event;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Gamification\Shared\Contract\GamificationEvent;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Unit\Http\Filters\UnitAssignmentConditionFilter;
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
        $events = $this->getEvents();

        return WebResponse::appView(
            'module.gamification.unit.assignment-conditions',
            compact('unit', 'assignmentConditions', 'events')
        );
    }

    public function edit(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition)
    {
        $events = $this->getEvents();
        $event = $unitAssignmentCondition->event;
        if (! $event || ! class_exists($event->event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $conditions = $event->event::requiredConditions();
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
        if (! $event || ! class_exists($event->event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $unitAssignmentCondition->unit_id = $unit->id;
        $unitAssignmentCondition->event_id = $event->id;
        $unitAssignmentCondition->user_id_column = $data['user_id_column'];
        $unitAssignmentCondition->count = $data['count'];
        $unitAssignmentCondition->priority = $data['priority'];

        $assignmentCondition = [];
        $conditions = $event->event::requiredConditions();
        foreach ($conditions as $key => $condition) {
            if (! ($value = $request->get($key))) {
                continue;
            }
            $assignmentCondition[$key] = $value;
        }
        $unitAssignmentCondition->condition = $assignmentCondition;

        $unitAssignmentCondition->save();

        return JsonResponse::success('شرایط مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition)
    {
        $unitAssignmentCondition->delete();

        return JsonResponse::success('شرایط مورد نظر با موفقیت حذف شد.');
    }

    public function updateForm(Unit $unit, Request $request)
    {
        $events = $this->getEvents();

        $event = Event::query()->find($request->get('event'));
        if (! $event || ! class_exists($event->event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = $event->event::requiredConditions();
        $columns = $event->payload['columns'] ?? [];
        $html = WebResponse::appViewRender(
            'module.gamification.unit.partials._assignment-condition-form',
            compact('unit', 'event', 'events', 'columns', 'conditions')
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

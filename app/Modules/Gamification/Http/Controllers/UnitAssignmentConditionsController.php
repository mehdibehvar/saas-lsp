<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Core\Event\Entities\Event;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Gamification\Contract\GamificationEvent;
use App\Modules\Gamification\Entities\Unit;
use App\Modules\Gamification\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Http\Filters\UnitAssignmentConditionFilter;
use App\Modules\Gamification\Validators\UnitAssignmentConditionValidator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use ReflectionClass;

class UnitAssignmentConditionsController
{
    public function list(Unit $unit, Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $assignmentConditions = (new UnitAssignmentConditionFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);
        $events = $this->getEvents();

        return WebResponse::appView(
            'module.gamification.unit.assignment-conditions',
            compact('unit', 'assignmentConditions', 'events')
        );
    }

    public function createOrUpdate(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition, Request $request)
    {
        $validator = UnitAssignmentConditionValidator::validateOrFail($request->all());
        $data = $validator->only(['event', 'user_id_column', 'count', 'conditions']);

        $event = Event::query()->find($data['event']);
        if (! $event || ! class_exists($event->event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $unitAssignmentCondition->unit_id = $unit->id;
        $unitAssignmentCondition->event_id = $event->id;
        $unitAssignmentCondition->user_id_column = $data['user_id_column'];
        $unitAssignmentCondition->count = $data['count'];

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
        $properties = $event->payload['properties'] ?? [];
        $html = WebResponse::appViewRender(
            'module.gamification.unit.partials._assignment-condition-form',
            compact('unit', 'event', 'events', 'properties', 'conditions')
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

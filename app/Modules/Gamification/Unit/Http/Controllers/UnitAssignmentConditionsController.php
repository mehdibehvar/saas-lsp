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

namespace App\Modules\Gamification\Unit\Http\Controllers;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\General\Services\BusinessEvent\ActionConditions;
use App\Core\General\Services\BusinessEvent\EventUtility;
use App\Core\General\Services\BusinessEvent\TargetUsers;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Event\Entities\Event;
use App\Modules\Gamification\Unit\Entities\Unit;
use App\Modules\Gamification\Unit\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Unit\Http\Filters\UnitAssignmentConditionFilter;
use App\Modules\Gamification\Unit\Validators\UnitAssignmentConditionValidator;
use Illuminate\Http\Request;

class UnitAssignmentConditionsController
{
    public function list(Unit $unit, Request $request)
    {
        $assignmentConditions = (new UnitAssignmentConditionFilter($unit))
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;
        $events = EventUtility::getEvents(BusinessEvent::class);

        return WebResponse::view(
            'modules.gamification.unit.assignment-conditions',
            compact('unit', 'assignmentConditions', 'events')
        );
    }

    public function edit(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition)
    {
        $events = EventUtility::getEvents(BusinessEvent::class);
        $event  = $unitAssignmentCondition->event;
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }
        $conditions = ActionConditions::getEventConditions($event);
        $targetUsers= TargetUsers::getEventTargetUsers($event);

        return WebResponse::view(
            'modules.gamification.unit.edit-assignment-conditions',
            compact('unit', 'event', 'events', 'conditions', 'targetUsers', 'unitAssignmentCondition')
        );
    }

    public function createOrUpdate(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition, Request $request)
    {
        $validator = UnitAssignmentConditionValidator::validateOrFail($request->all());
        $data      = $validator->only(['event', 'user_id_column', 'count', 'priority', 'conditions']);

        $event = Event::query()->find($data['event']);
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $unitAssignmentCondition->unit_id        = $unit->id;
        $unitAssignmentCondition->event_id       = $event->id;
        $unitAssignmentCondition->user_id_column = $data['user_id_column'] ?? null;
        $unitAssignmentCondition->count          = $data['count']          ?? null;
        $unitAssignmentCondition->priority       = $data['priority']       ?? null;
        if ($antiAction = ActionConditions::getEventFallbackAction($event)) {
            $unitAssignmentCondition->condition = $antiAction;
        } else {
            $unitAssignmentCondition->condition = ActionConditions::getEventProperties($event, $request);
        }
        $unitAssignmentCondition->save();

        return JsonResponse::success('شرایط مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(UnitAssignmentCondition $unitAssignmentCondition)
    {
        $unitAssignmentCondition->delete();

        return JsonResponse::success('شرایط مورد نظر با موفقیت حذف شد.');
    }

    // TODO: refactor method updateForm.
    public function updateForm(Unit $unit, Request $request)
    {
        $events = EventUtility::getEvents(BusinessEvent::class);

        $event = Event::query()->find($request->get('event'));
        if (!EventUtility::eventIsValid($event)) {
            return JsonResponse::forbidden('رویداد مورد نظر یافت نشد.');
        }

        $conditions = ActionConditions::getEventConditions($event);
        $targetUsers= TargetUsers::getEventTargetUsers($event);
        $html       = WebResponse::viewRender(
            'modules.gamification.unit.partials._assignment-condition-form',
            compact('unit', 'event', 'events', 'targetUsers', 'conditions')
        );

        return JsonResponse::success('', ['html' => $html]);
    }
}

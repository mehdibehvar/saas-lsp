<?php

namespace App\Modules\Gamification\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Gamification\Entities\Unit;
use App\Modules\Gamification\Entities\UnitAssignmentCondition;
use App\Modules\Gamification\Http\Filters\UnitAssignmentConditionFilter;
use App\Modules\Gamification\Validators\UnitAssignmentConditionValidator;
use Illuminate\Http\Request;

class UnitAssignmentConditionsController
{
    public function list(Unit $unit, Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $assignmentConditions = (new UnitAssignmentConditionFilter)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

        return WebResponse::appView(
            'module.gamification.unit.assignment-conditions',
            compact('unit', 'assignmentConditions')
        );
    }

    public function createOrUpdate(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition, Request $request)
    {
        $validator = UnitAssignmentConditionValidator::validateOrFail($request->all());
        $data = $validator->only(['event', 'user_id_column', 'count', 'conditions']);

        $unitAssignmentCondition->unit_id = $unit->id;
        $unitAssignmentCondition->event = $data['event'];
        $unitAssignmentCondition->user_id_column = $data['user_id_column'];
        $unitAssignmentCondition->count = $data['count'];
        $unitAssignmentCondition->condition = $data['condition'] ?? null;
        $unitAssignmentCondition->save();

        return JsonResponse::success('شرایط مورد نظر با موفقیت ذخیره شد.');
    }

    public function delete(Unit $unit, UnitAssignmentCondition $unitAssignmentCondition)
    {
    }
}

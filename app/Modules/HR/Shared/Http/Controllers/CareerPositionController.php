<?php

namespace App\Modules\HR\Shared\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Entities\Team;
use App\Modules\HR\Shared\Validators\AddCareerPositionValidator;
use Illuminate\Http\Request;

class CareerPositionController extends Controller
{
    public function index(Request $request)
    {
        return WebResponse::appView('module.hr.position.list');
    }

    public function add(Request $request)
    {
        $positions = Position::all();
        $teams = Team::all();

        return WebResponse::appView('module.hr.position.form-add', compact('positions', 'teams'));
    }

    public function create(Request $request)
    {
        $addCareerPositionValidator = AddCareerPositionValidator::validateOrFail($request->all());

        try {
            Position::create([
                'name_fa' => $addCareerPositionValidator->get('name_fa'),
                'name_en' => $addCareerPositionValidator->get('name_en'),
                'team_ids' => $addCareerPositionValidator->get('team_ids'),
                'parent_id' => $addCareerPositionValidator->get('parent_id'),
                'icon' => $addCareerPositionValidator->get('icon')[0],
                'color' => $addCareerPositionValidator->get('color')[0],
                'meta' => [
                    'min_salary' => $addCareerPositionValidator->get('min_salary'),
                    'max_salary' => $addCareerPositionValidator->get('min_salary'),
                    'work_hours' => $addCareerPositionValidator->get('work_hours'),
                ],
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('فرصت شغلی ایجاد شد');
    }

    public function edit(Request $request)
    {
        return WebResponse::appView('module.hr.position.form-add');
    }
}

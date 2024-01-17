<?php

namespace App\Modules\HR\Shared\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Team;
use App\Modules\HR\Shared\Validators\AddTeamValidator;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();

        return WebResponse::view('modules.hr.team.list', compact('teams'));
    }

    public function add()
    {
        $managers = Employee::managers();

        return WebResponse::view('modules.hr.team.form-add', compact('managers'));
    }

    public function createOrUpdate(Request $request)
    {
        $addTeamValidator = AddTeamValidator::validateOrFail($request->all());

        try {
            Team::create([
                'name_fa' => $addTeamValidator->get('name_fa'),
                'name_en' => $addTeamValidator->get('name_en'),
                'manger_id' => $addTeamValidator->get('manager_id'),
                'icon' => $addTeamValidator->get('icon'),
                'color' => $addTeamValidator->get('color'),
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('تیم ایجاد شد');
    }

    public function edit()
    {
        $managers = Employee::managers();

        return WebResponse::view('modules.hr.team.form-add', compact('managers'));
    }
}

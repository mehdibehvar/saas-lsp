<?php

namespace App\Modules\HR\Shared\Http\Controllers;

use App\Core\Access\Entities\Role;
use App\Core\Access\Events\UserPositionUpdated;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\HR\Shared\DTOs\EmployeeContractType;
use App\Modules\HR\Shared\DTOs\EmployeeStatus;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Entities\Team;
use App\Modules\HR\Shared\Validators\AddEmployeeValidator;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::all();

        return WebResponse::appView('module.hr.employees.list', compact('employees'));
    }

    public function addOrEditForm(Request $request, Employee $employee)
    {
        $users = User::all();
        $teams = Team::all();
        $positions = Position::all();
        $contractTypes = EmployeeContractType::persianList();
        $employees = Employee::all();
        $statuses = EmployeeStatus::persianList();

        return WebResponse::appView('module.hr.employees.form-add', compact('users', 'teams', 'positions', 'contractTypes', 'employees', 'statuses', 'employee'));
    }

    public function createOrUpdate(Request $request)
    {
        $addEmployeeValidator = AddEmployeeValidator::validateOrFail($request->all());

        try {
            $data = [
                'user_id' => $addEmployeeValidator->get('user_id')[0],
                'full_name' => $addEmployeeValidator->get('full_name'),
                'infos' => [
                    'mobile' => $addEmployeeValidator->get('mobile'),
                    'gender' => $addEmployeeValidator->get('gender')[0],
                    'address' => $addEmployeeValidator->get('address'),
                ],
                'team_id' => $addEmployeeValidator->get('team_id'),
                'position_id' => $addEmployeeValidator->get('position_id')[0],
                'contract_type' => $addEmployeeValidator->get('contract_type')[0],
                'supervisor_employee_id' => $addEmployeeValidator->get('supervisor_employee_id'),
                'description' => $addEmployeeValidator->get('description'),
                'salary' => $addEmployeeValidator->get('salary'),
                'starts_at' => $addEmployeeValidator->get('starts_at'),
                'ends_at' => $addEmployeeValidator->get('ends_at'),
            ];

            if ($addEmployeeValidator->get('employee_id')) {
                Employee::find($addEmployeeValidator->get('employee_id'))->update($data);

                //TODO: User position updated => when position is updated also user access must be updated
                UserPositionUpdated::dispatch($addEmployeeValidator->get('user_id')[0], Position::find($addEmployeeValidator->get('position_id')[0])->roles);

                return JsonResponse::success('کارمند بروزرسانی شد');
            }

            Employee::firstOrCreate(['user_id' => $data['user_id']], $data);

            //TODO: User position updated => when position is updated also user access must be updated
            UserPositionUpdated::dispatch($addEmployeeValidator->get('user_id')[0], Position::find($addEmployeeValidator->get('position_id')[0])->roles);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('کارمند ایجاد شد');
    }
}

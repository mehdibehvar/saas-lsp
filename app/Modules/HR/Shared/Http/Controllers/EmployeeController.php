<?php

namespace App\Modules\HR\Shared\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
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
        return WebResponse::appView('module.hr.employees.list');
    }

    public function add(Request $request)
    {
        $users = User::all();
        $teams = Team::all();
        $positions = Position::all();
        $contractTypes = EmployeeContractType::persianList();
        $employees = Employee::all();
        $statuses = EmployeeStatus::persianList();

        return WebResponse::appView('module.hr.employees.form-add', compact('users', 'teams', 'positions', 'contractTypes', 'employees', 'statuses'));
    }

    public function createOrUpdate(Request $request)
    {
        $addEmployeeValidator = AddEmployeeValidator::validateOrFail($request->all());

        Employee::create([
            'user_id' => $addEmployeeValidator->get('user_id'),
            'infos' => [
                'full_name' => $addEmployeeValidator->get('full_name'),
                'mobile' => $addEmployeeValidator->get('mobile'),
                'gender' => $addEmployeeValidator->get('gender'),
                'address' => $addEmployeeValidator->get('address'),
            ],
            'team_id' => $addEmployeeValidator->get('team_id'),
            'position_id' => $addEmployeeValidator->get('position_id'),
            'contract_type' => $addEmployeeValidator->get('contract_type')[0],
            'supervisor_employee_id' => $addEmployeeValidator->get('supervisor_employee_id'),
            'description' => $addEmployeeValidator->get('description'),
        ]);
    }

    public function edit(Request $request)
    {
        return WebResponse::appView('module.hr.employees.form-add');
    }
}

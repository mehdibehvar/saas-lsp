<?php

namespace App\Modules\HR\Shared\Http\Controllers;

use App\Core\Access\Events\UserPositionUpdated;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Entities\Team;
use App\Modules\HR\Shared\Enums\Positions;
use App\Modules\HR\Shared\Http\Filters\EmployeeFilter;
use App\Modules\HR\Shared\Http\Resources\EmployeeEditFormResourceCollection;
use App\Modules\HR\Shared\Validators\AddEmployeeValidator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = (new EmployeeFilter)
            ->search($request->get('s'))
            ->whereNotIn('position_id', [Positions::User->value, Positions::Employee->value])
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::view('modules.hr.employees.list', compact('employees'));
    }

    public function addOrEditForm(Request $request, Employee $employee)
    {
        if(in_array($employee->position_id, [Positions::User->value, Positions::Employee->value])){
            return redirect()->route('hr.employees.list');
        }

        $teams = Team::all();
        $positions = Position::all();
        $contractTypes = EmployeeContractType::persianList();
        $statuses = EmployeeStatus::persianList();

        $employee = (new EmployeeEditFormResourceCollection($employee, $positions, $teams, $contractTypes, $statuses))->toArray($request);

        return WebResponse::view('modules.hr.employees.form-add', compact('employee'));
    }

    public function createOrUpdate(Request $request)
    {
        $addEmployeeValidator = AddEmployeeValidator::validateOrFail($request->all());

        try {
            $data = [
                'user_id' => $addEmployeeValidator->get('user_id'),
                'full_name' => $addEmployeeValidator->get('full_name'),
                'infos' => [
                    'mobile' => $addEmployeeValidator->get('mobile'),
                    'gender' => $addEmployeeValidator->get('gender'),
                    'address' => $addEmployeeValidator->get('address'),
                ],
                'team_id' => $addEmployeeValidator->get('team_id'),
                'position_id' => $addEmployeeValidator->get('position_id'),
                'other_positions' => $addEmployeeValidator->get('other_positions'),
                'contract_type' => $addEmployeeValidator->get('contract_type'),
                'supervisor_employee_id' => $addEmployeeValidator->get('supervisor'),
                'description' => $addEmployeeValidator->get('description'),
                'salary' => $addEmployeeValidator->get('salary'),
                'starts_at' => $addEmployeeValidator->get('starts_at'),
                'ends_at' => $addEmployeeValidator->get('ends_at'),
                'status' => $addEmployeeValidator->get('status')
            ];

            if ($addEmployeeValidator->get('employee_id')) {
                Employee::find($addEmployeeValidator->get('employee_id'))->update($data);
                $mainPositionRoles = Position::find($addEmployeeValidator->get('position_id'))->roles ?? [];
                $otherPositionsRoles = Position::findMany($addEmployeeValidator->get('other_positions'))->pluck('roles')->toArray();

                UserPositionUpdated::dispatch($addEmployeeValidator->get('user_id'), array_merge($mainPositionRoles, ...$otherPositionsRoles));

                return JsonResponse::success('کارمند بروزرسانی شد');
            }

            Employee::firstOrCreate(['user_id' => $data['user_id']], $data);

            UserPositionUpdated::dispatch($addEmployeeValidator->get('user_id'), Position::find($addEmployeeValidator->get('position_id'))->roles);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('کارمند ایجاد شد');
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $data = Employee::query()
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where('id', '=', $searchKey)
                    ->orWhere('full_name', 'like', "%$searchKey%");
            })
            ->active()
            ->notUser()
            ->select(['id', 'user_id', 'full_name'])
            ->paginate(config('pagination.default_per_page'));

        return JsonResponse::success('', compact('data'));
    }
}

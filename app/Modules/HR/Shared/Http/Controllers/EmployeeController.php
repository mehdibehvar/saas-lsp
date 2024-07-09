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

namespace App\Modules\HR\Shared\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Entities\Team;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Enums\Positions;
use App\Modules\HR\Shared\Http\Filters\EmployeeFilter;
use App\Modules\HR\Shared\Http\Resources\EmployeeEditFormResourceCollection;
use App\Modules\HR\Shared\Services\EmployeeService;
use App\Modules\HR\Shared\Validators\AddEmployeeValidator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = (new EmployeeFilter())
            ->with('user.media')
            ->search($request->get('s'))
            ->whereNotIn('position_id', [Positions::User->value, Positions::Employee->value])
            ->orderByDesc('id')
            ->paginate(config('pagination.default_per_page'))
        ;

        return WebResponse::view('modules.hr.employees.list', compact('employees'));
    }

    public function addOrEditForm(Request $request, Employee $employee)
    {
        if (\in_array($employee->position_id, [Positions::User->value, Positions::Employee->value], true)) {
            return redirect()->route('hr.employees.list');
        }

        $teams         = Team::all();
        $positions     = Position::all();
        $contractTypes = EmployeeContractType::persianList();
        $statuses      = EmployeeStatus::persianList();

        $employee = (new EmployeeEditFormResourceCollection(
            $employee,
            $positions,
            $teams,
            $contractTypes,
            $statuses
        ))->toArray($request);

        return WebResponse::view(
            'modules.hr.employees.form-add',
            compact('employee')
        );
    }

    public function createOrUpdate(Request $request)
    {
        AddEmployeeValidator::validateOrFail($request->all());
        $employeeDto          = EmployeeDTO::fromRequest($request);

        $user = User::query()->find($request->get('user_id'));

        if(! $user) {
            return JsonResponse::error('کارمندی با این شناسه یافت نشد.');
        }

        (new EmployeeService($user))->save($employeeDto);

        return JsonResponse::success('کارمند ذخیره شد', [
            'backUrl' => route('hr.employees.list'),
        ]);
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key       = $request->get('key', 'id');
        $value     = $request->get('value', 'full_name');

        $data = Employee::query()
            ->when($searchKey, static function (Builder $query) use ($searchKey): void {
                $query->where('id', '=', $searchKey)
                    ->orWhere('full_name', 'like', "%{$searchKey}%")
                ;
            })
            ->active()
            ->notUser()
            ->select(["{$key} as key", "{$value} as value"])
            ->paginate(config('pagination.default_per_page'))
        ;

        return JsonResponse::success('', compact('data'));
    }
}

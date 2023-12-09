<?php

namespace App\Modules\HR\Shared\Services;

use App\Core\Access\Entities\Role;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\Positions;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\Level;
use App\Modules\LMS\Faculty\Enums\Status;
use App\Modules\LMS\Faculty\Enums\Type;
use App\Modules\LMS\Product\Entities\Product;

class EmployeeService
{
    public function __construct(private readonly User $user, private readonly EmployeeDTO $employeeDTO)
    {
    }

    public function save(): bool
    {
        $employee = Employee::findByUserId($this->user->id);
        $mainPositionRoles = $this->getMainPositionRoles();
        $otherPositionsRoles = $this->getOtherPositionsRoles();

        if (!$employee) {
            return $this->createEmployee($mainPositionRoles, $otherPositionsRoles);
        }

        return $this->updateEmployee($employee, $mainPositionRoles, $otherPositionsRoles);
    }

    public function assignPermissions(array $rolesIDs): bool
    {
        $roles = Role::query()->findMany($rolesIDs);
        $permissions = [];

        foreach ($roles as $role) {
            if (!$role->module_id) {
                continue;
            }
            $subModules = Platform::query()
                ->where('parent_id', Platform::find($role->module_id)->id)
                ->where('type', PlatformType::SubModule)
                ->get();

            //Giving module permission to the user
            foreach ($role->permissions as $permission) {
                $moduleName = strtolower(explode('_', $role->name_en)[0]);
                $permissions[] = "$moduleName:$permission";
            }

            //Giving submodule permissions of the above module to the user
            foreach ($subModules as $subModule) {
                foreach ($role->permissions as $permission) {
                    $permissions[] = "$subModule->slug:$permission";
                }
            }
        }

        return User::query()->find($this->user->id)->update([
            'permissions' => array_values(array_unique($permissions)),
        ]);
    }

    private function createEmployee(array $mainPositionRoles, array $otherPositionsRoles): bool
    {
        $data = $this->prepareEmployeeData();
        $data['user_id'] = $this->user->id;

        $employee = Employee::query()->create($data);

        $this->facultyForTeacherEmployee($employee);

        return $this->assignPermissions($this->mergeMainPositionAndOtherPositionsRoles($mainPositionRoles, $otherPositionsRoles));
    }

    private function updateEmployee(Employee $employee, array $mainPositionRoles, array $otherPositionsRoles): bool
    {
        $data = $this->prepareEmployeeData();

        $employee->update($data);

        $this->facultyForTeacherEmployee(Employee::find($employee->id));

        return $this->assignPermissions($this->mergeMainPositionAndOtherPositionsRoles($mainPositionRoles, $otherPositionsRoles));
    }

    private function getMainPositionRoles(): array
    {
        return Position::query()
            ->find($this->employeeDTO->getPositionId())
            ->roles ?? [];
    }

    private function getOtherPositionsRoles(): array
    {
        return Position::query()
            ->whereIn('id', $this->employeeDTO->getOtherPositions())
            ->pluck('roles')
            ->toArray();
    }

    private function prepareEmployeeData(): array
    {
        return [
            'full_name' => $this->employeeDTO->getFullName(),
            'infos' => $this->employeeDTO->getInfo(),
            'team_id' => $this->employeeDTO->getTeamId(),
            'position_id' => $this->employeeDTO->getPositionId(),
            'other_positions' => $this->employeeDTO->getOtherPositions(),
            'contract_type' => $this->employeeDTO->getContractType(),
            'supervisor_employee_id' => $this->employeeDTO->getSupervisorEmployeeId(),
            'description' => $this->employeeDTO->getDescription(),
            'salary' => $this->employeeDTO->getSalary(),
            'starts_at' => $this->employeeDTO->getStartsAt(),
            'ends_at' => $this->employeeDTO->getEndsAt(),
            'status' => $this->employeeDTO->getStatus()
        ];
    }

    private function facultyForTeacherEmployee(Employee $employee): bool
    {
        if (
            $employee->position_id == Positions::Teacher->value
            || in_array(Positions::Teacher->value, $employee->other_positions)
        ) {

            Faculty::query()->firstOrCreate(['user_id' => $employee->user_id], [
                'type' => Type::Teacher,
                'level' => Level::SENIOR,
                'status' => Status::Active,
            ]);

            return true;
        }

        Faculty::query()
            ->where('user_id', $employee->user_id)
            ->where('type', Type::Teacher)
            ->delete();

        return true;
    }

    private function mergeMainPositionAndOtherPositionsRoles(array $mainPositionRoles, array $otherPositionsRoles): array
    {
        return array_values(array_unique(array_merge($mainPositionRoles, ...$otherPositionsRoles)));
    }
}

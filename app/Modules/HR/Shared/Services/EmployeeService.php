<?php

namespace App\Modules\HR\Shared\Services;

use App\Core\Access\Entities\Role;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Utilities\EmployeePositionUtility;

class EmployeeService
{
    public function __construct(private readonly User $user)
    {
    }

    public function save(EmployeeDTO $employeeDTO): void
    {
        EmployeePositionUtility::clearSimpleUserCache($this->user->id);
        $employee = Employee::findByUserId($this->user->id);

        if (! $employee) {
            $this->createEmployee($employeeDTO);
            return;
        }

        $this->updateEmployee($employee, $employeeDTO);
    }

    public function assignPermissions(int $mainPositionId, array $otherPositionsId = []): bool
    {
        EmployeePositionUtility::clearSimpleUserCache($this->user->id);
        $mainPositionRoles = $this->getMainPositionRoles($mainPositionId);
        $otherPositionsRoles = $this->getOtherPositionsRoles($otherPositionsId);
        $rolesIDs = $this->mergeMainPositionAndOtherPositionsRoles($mainPositionRoles, $otherPositionsRoles);

        $roles = Role::query()->with('module.children')->findMany($rolesIDs);

        $permissions = [];

        foreach ($roles as $role) {
            if (! $role->module) {
                continue;
            }

            $subModules = $role->module->children->where('type', PlatformType::SubModule);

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

        return $this->user->update([
            'permissions' => array_values(array_unique($permissions)),
        ]);
    }

    private function createEmployee(EmployeeDTO $employeeDTO): void
    {
        $data = $this->prepareEmployeeData($employeeDTO);
        $data['user_id'] = $this->user->id;

        $employee = Employee::query()->create($data);

        if ($employeeDTO->getUniqueId()) {
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $employeeDTO->getUniqueId(),
                entityId: $employee->user_id,
                entityType: 'users'
            ));
        }
    }

    private function updateEmployee(Employee $employee, EmployeeDTO $employeeDTO): void
    {
        $data = $this->prepareEmployeeData($employeeDTO);

        $employee->update($data);
    }

    private function getMainPositionRoles(int $mainPositionId): array
    {
        return Position::query()->find($mainPositionId)->roles ?? [];
    }

    private function getOtherPositionsRoles(array $otherPositionsId = []): array
    {
        return Position::query()->whereIn('id', $otherPositionsId)->pluck('roles')->toArray();
    }

    private function prepareEmployeeData(EmployeeDTO $employeeDTO): array
    {
        return [
            'full_name' => $employeeDTO->getFullName(),
            'infos' => $employeeDTO->getInfo(),
            'team_id' => $employeeDTO->getTeamId(),
            'position_id' => $employeeDTO->getPositionId(),
            'other_positions' => $employeeDTO->getOtherPositions(),
            'contract_type' => $employeeDTO->getContractType(),
            'supervisor_employee_id' => $employeeDTO->getSupervisorEmployeeId(),
            'description' => $employeeDTO->getDescription(),
            'salary' => $employeeDTO->getSalary(),
            'starts_at' => $employeeDTO->getStartsAt(),
            'ends_at' => $employeeDTO->getEndsAt(),
            'status' => $employeeDTO->getStatus()
        ];
    }

    private function mergeMainPositionAndOtherPositionsRoles(array $mainPositionRoles, array $otherPositionsRoles): array
    {
        return array_values(array_unique(array_merge($mainPositionRoles, ...$otherPositionsRoles)));
    }
}

<?php

namespace App\Criteria;

use App\Core\Access\Enums\PermissionType;
use App\Core\Access\Enums\RoleLevel;
use InvalidArgumentException;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class HasModulePermissionCriteria implements CriteriaInterface
{
    public function __construct
    (
        protected string|null                $module,
        protected string|PermissionType|null $permissionType,
        protected string|RoleLevel|null      $roleLevel
    )
    {
        $this->permissionType = $this->convertToEnum(
            value: $this->permissionType,
            enumClass: PermissionType::class
        );
        $this->roleLevel = $this->convertToEnum(
            value: $this->roleLevel,
            enumClass: RoleLevel::class
        );
    }

    public function apply($model, RepositoryInterface $repository)
    {
        if ($this->shouldApplyFilter()) return $model;

        if ($this->permissionType) return $this->filterByPermissionType($model);

        if ($this->roleLevel) return $this->filterByRoleLevel($model);
    }

    private function shouldApplyFilter(): bool
    {
        return is_null($this->module) || (is_null($this->roleLevel) && is_null($this->permissionType));
    }

    private function filterByRoleLevel($model)
    {
        $permissions = $this->getPermissionsForRoleLevelAndAbove($this->roleLevel);

        return $model->where(function ($query) use ($permissions) {
            foreach ($permissions as $permission) {
                $query->WhereJsonContains('permissions', "{$this->module}:$permission");
            }
        });
    }

    private function getPermissionsForRoleLevelAndAbove(RoleLevel $roleLevel): array
    {
        return collect(RoleLevel::cases())
            ->filter(fn($level) => $level->value >= $roleLevel->value)
            ->flatMap(fn($level) => $level->permissions())
            ->unique()
            ->values()
            ->toArray();
    }

    private function filterByPermissionType($model)
    {
        return $model->whereJsonContains('permissions', "{$this->module}:{$this->permissionType->value}");
    }

    private function convertToEnum(mixed $value, string $enumClass)
    {
        if (is_null($value)) return null;
        if ($value instanceof $enumClass) return $value;

        if (is_string($value)) {
            $pascalCaseValue = str_replace(
                ' ',
                '',
                ucwords(str_replace('_', ' ', $value))
            );

            $enumValue = collect($enumClass::cases())->firstWhere('name', $pascalCaseValue);

            return $enumValue ??
                throw new InvalidArgumentException("Invalid value '$value' for enum '$enumClass'.");
        }
        throw new InvalidArgumentException("Expected a string or an instance of '$enumClass'" );
    }
}

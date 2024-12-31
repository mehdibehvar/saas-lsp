<?php

namespace App\Criteria;

use App\Core\Access\Enums\RoleLevel;
use InvalidArgumentException;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class HasModulePermissionCriteria implements CriteriaInterface
{
    public function __construct
    (
        protected ?string $module,
        protected ?RoleLevel   $roleLevel
    )
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        if ($this->shouldApplyFilter()) return $model;

        $permissions = $this->getPermissionsForRoleLevelAndAbove($this->roleLevel);

        return $this->applyPermissionsFilter($model, $permissions);
    }

    private function getPermissionsForRoleLevelAndAbove(RoleLevel $roleLevel): array
    {
        $levels = RoleLevel::cases();
        $filteredLevels = array_filter($levels, fn($level) => $level->value >= $roleLevel->value);

        $permissions = [];
        foreach ($filteredLevels as $level) {
            $permissions = array_merge($permissions, $level->permissions());
        }
        return array_unique($permissions);
    }

    private function shouldApplyFilter(): bool
    {
        return is_null($this->module) || is_null($this->roleLevel);
    }

    private function applyPermissionsFilter($model, array $permissions)
    {
        return $model->where(function ($query) use ($permissions) {
            foreach ($permissions as $permission) {
                $query->orWhereJsonContains('permissions', "{$this->module}:$permission");
            }
        });
    }

}

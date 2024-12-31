<?php

namespace App\Criteria;

use App\Core\Access\Enums\RoleLevel;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class HasModulePermission implements CriteriaInterface
{
    public function __construct
    (
        protected  string    $module,
        protected  RoleLevel $roleLevel
    ){}

    public function apply($model, RepositoryInterface $repository)
    {
        $permissions = $this->getPermissionsForRoleLevelAndAbove($this->roleLevel);

        return $model->where(function ($query) use ($permissions) {
            foreach ($permissions as $permission) {
                $query->orWhereJsonContains('permissions', "{$this->module}:$permission");
            }
        });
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
}

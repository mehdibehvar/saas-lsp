<?php

namespace Core\Access\Entities;

use Carbon\Carbon;
use Core\Access\Exceptions\Business\PermissionApplicationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read string name
 * @property-read string name_fa
 * @property-read array permissions
 * @property-read Carbon created_at
 * @property-read Carbon updated_at
 * */
class Role extends Model
{
//SoftDeletes
    use HasFactory;

    public $table = 'user_roles';
    public $primaryKey = 'name_en';
    public $incrementing = false;

    public function getRouteKeyName()
    {
        return 'name_en';
    }

    /**
     * @throws PermissionApplicationException
     */
    public function addPermission(array $permissions): self
    {
        if (!Permission::whereIn('name_en', $permissions)->exists()) {
            throw PermissionApplicationException::permissionDoesNotExist();
        }

        $currentRolePermissions = $this->permissions;

        $permissions = array_unique(array_merge($currentRolePermissions, $permissions), SORT_REGULAR);

        $this->attributes['permissions'] = json_encode($permissions);

        return $this;
    }

    public function getPermissionsAttribute(): array
    {
        return json_decode($this->attributes['permissions'] ?? '', true) ?? [];
    }
}

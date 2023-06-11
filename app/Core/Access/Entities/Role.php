<?php

namespace App\Core\Access\Entities;

use App\Core\Access\Enums\RoleLevel;
use Illuminate\Database\Eloquent\Model;
use App\Core\Access\Database\Factories\RoleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use App\Core\Access\Exceptions\Business\PermissionApplicationException;

/**
 * @property-read string name
 * @property-read string name_fa
 * @property-read string name_en
 * @property-read array permissions
 * @property-read \Illuminate\Support\Carbon created_at
 * @property-read \Illuminate\Support\Carbon updated_at
 * */
class Role extends Model
{
    //SoftDeletes
    use HasFactory;
    use EntityHasMetadataTrait;

    public $table = 'user_roles';

    protected $guarded = [];

    protected $casts = [
        'permissions' => 'array',
        'level' => RoleLevel::class,
    ];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata
    {
        return new EntityMetadata('Role', 'تقش کاربری');
    }

    protected static function newFactory()
    {
        return RoleFactory::new();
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

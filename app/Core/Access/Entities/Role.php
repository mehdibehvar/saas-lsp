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

namespace App\Core\Access\Entities;

use App\Core\Access\Database\Factories\RoleFactory;
use App\Core\Access\Enums\RoleLevel;
use App\Core\Access\Exceptions\Business\PermissionApplicationException;
use App\Core\Platform\Entities\Platform;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string name
 * @property string name_fa
 * @property string name_en
 * @property array permissions
 * @property Carbon created_at
 * @property Carbon updated_at
 *
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Role extends BaseModel
{
    // SoftDeletes
    use HasFactory;

    public $table = 'user_roles';

    protected $guarded = [];

    protected $casts = [
        'permissions' => 'array',
        'level'       => RoleLevel::class,
    ];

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

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey, $inClient): void {
                $query
                    ->when(!$inClient, static function (Builder $query) use ($searchKey): void {
                        $query->orWhere('id', '=', $searchKey);
                    })
                    ->orWhere('name_en', 'like', "%{$searchKey}%")
                    ->orWhere('name_fa', 'like', "%{$searchKey}%")
                ;
            })
        ;
    }

    protected static function newFactory()
    {
        return RoleFactory::new();
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}

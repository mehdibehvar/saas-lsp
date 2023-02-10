<?php

namespace App\Core\Access\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Access\Entities\Permission;
use App\Core\Access\Exceptions\Business\PermissionApplicationException;
use App\Core\Access\Http\Filters\RolesFilter;
use App\Core\Access\Entities\Role;
use App\Core\Access\Validators\UpdateRolePermissionValidator;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function list(Request $request)
    {
        $roleFilters = new RolesFilter();

        $roles = $roleFilters->search($request->get('s'))
            ->get();

        return app_view('module.core.role.list', compact('roles'));
    }


    public function edit(Request $request, Role $role)
    {
        $permissions = Permission::all();

        return app_view('module.core.role.form-edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $permissions = UpdateRolePermissionValidator::validateOrFail($request->all());

        try {
            $role->addPermission($permissions->get('permissions'))->save();
        } catch (PermissionApplicationException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('درسترسی ها بروزرسانی شد');
    }
}

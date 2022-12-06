<?php

namespace Core\Access\Http\Controllers;

use App\Services\ResponseFactory\JsonResponse;
use Core\Access\Entities\Permission;
use Core\Access\Exceptions\Business\PermissionApplicationException;
use Core\Access\Http\Filters\RolesFilter;
use Core\Access\Entities\Role;
use Core\Access\Validators\UpdateRolePermissionValidator;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function list(Request $request)
    {
        $roleFilters = new RolesFilter();

        $roles = $roleFilters->search($request->get('search-keyword'))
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

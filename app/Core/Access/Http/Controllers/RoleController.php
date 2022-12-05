<?php

namespace Core\Access\Http\Controllers;

use Core\Access\Http\Filters\RolesFilter;
use Core\Access\Entities\Role;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function list(Request $request)
    {
        $roleFilters = new RolesFilter();

        $roles = $roleFilters->search($request->get('searchKeyword'))
            ->get();

        return app_view('module.core.role.list', compact('roles'));
    }


    public function edit(Request $request, Role $role)
    {
        return app_view('module.core.role.form-edit', compact('role'));
    }

}

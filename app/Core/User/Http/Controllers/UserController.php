<?php

namespace Core\User\Http\Controllers;

use Core\Access\Entities\Role;
use Core\User\Http\Filters\UsersFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function list(Request $request)
    {
        $usersFilter = new UsersFilter();
//        $usersFilter->eagerLoad(['enrollments.product']);

        $paginatePerPage = $request->get('paginate_per_page') ?? config('pagination.default_per_page');

        $users = $usersFilter
            ->role($request->get('role'))
            ->search($request->get('searchKeyword'))
            ->paginate($paginatePerPage);

        $roles = Role::all();

        return app_view('module.core.user.list', compact('users', 'roles'));
    }

    public function loginAs()
    {

    }
}

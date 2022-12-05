<?php

namespace Core\User\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use App\Services\User\UserService;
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

    public function loginAsAnotherUser(Request $request)
    {
        session('current_user', UserService::user()->id);

        UserService::logout();

        UserService::loginUsingId($request->id);

        return WebResponse::redirect('core.user.list');
    }

    public function loginAsYourself(Request $request)
    {
        if (session()->exists('current_user')) {
            UserService::logout();

            UserService::loginUsingId($request->id);
        }

        return WebResponse::redirect('core.user.list');
    }
}

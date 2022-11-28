<?php

namespace Core\User\Http\Controllers\Web;

use App\Services\Access\AccessService;
use App\Utilities\ResponseFactory;
use Core\User\Entities\Role;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UsersController extends Controller
{
    public function __construct()
    {
    }

    public function list(Request $request)
    {
        AccessService::redirectToForbiddenPageIfDoesNotHaveTheRole(['manage_users', 'manage_orders', 'use_crm']);

        $pageSize = 10;
        $selectedRole = $request->get('role');
        $searchKeyword = $request->get('s');
        $usersQuery = User::with('enrollments.product', 'utm_log');

        if (!empty($selectedRole)) {
            $usersQuery->whereJsonContains('roles', [$selectedRole]);
        } elseif (is_numeric($searchKeyword) && strlen($searchKeyword) < 8) {
            $usersQuery->where('id', $searchKeyword);
        } elseif (!empty($searchKeyword)) {
            $usersQuery
                ->Where('email', 'like', "%$searchKeyword%")
                ->orWhere('display_name', 'like', "%$searchKeyword%")
                ->orWhere('mobile', 'like', "%$searchKeyword%");
        }
        $usersQuery->latest('created_at');

        $users = $usersQuery->paginate($pageSize);
        $roles = Role::all()->pluck('name')->toArray();
        $currentUser = $this->userService->user();
        return ResponseFactory::theme('app.customers.users.index', compact('users', 'roles', 'currentUser'));
    }
}

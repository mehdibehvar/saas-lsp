<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Entities\Role;
use Modules\User\Entities\User;
use Services\User\UserService;

class UsersController extends Controller
{
    public function __construct(private readonly UserService $userService)
    {
    }

    private static function authorize()
    {
//        authorize(['manage_users', 'manage_orders', 'use_crm']);
    }

    public function list(Request $request)
    {
//        self::authorize();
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
        $current_user = $this->userService->user();
        return ResponseFactory::theme('app.customers.users.index', compact('users', 'roles', 'paginator', 'current_user'));
    }
}

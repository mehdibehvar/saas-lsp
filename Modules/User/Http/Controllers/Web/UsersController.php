<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Entities\User;

class UsersController extends Controller
{
    public function __construct()
    {
    }

    private static function authorize()
    {
//        authorize(['manage_users', 'manage_orders', 'use_crm']);
    }

    public function list(Request $request)
    {
//        self::authorize();
//        global $wp_roles;
        $pageSize = 10;
        $selectedRole = $request->get('role');
        $searchKeyword = $request->get('s');
        $usersQuery = User::with('enrollments.product', 'utm_log');

        if (!empty($selected_role)) {
            $usersQuery->whereJsonContains('roles', [$selected_role]);
        } elseif (is_numeric($searchKeyword) && strlen($searchKeyword) < 8) {
            $usersQuery->where('id', $searchKeyword);

        } elseif (!empty($searchKeyword)) {
            $usersQuery
                ->Where('email', 'like', "%$searchKeyword%")
                ->orWhere('display_name', 'like', "%$searchKeyword%")
                ->orWhere('mobile', 'like', "%$searchKeyword%");
        }
        $usersQuery->latest('user_registered');

        $users = $usersQuery->paginate($pageSize);
        $roles = collect($wp_roles->role_names)->map(function ($item, $key) {
            return ['id' => $key, 'name' => $item];
        })->values()->toArray();
        $current_user = AuthWeb::user();
        return ResponseFactory::view('app.customers.users.index', compact('users', 'roles', 'paginator', 'current_user'));
    }
}

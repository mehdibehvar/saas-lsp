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
        authorize(['manage_users', 'manage_orders', 'use_crm']);
    }

    public function list(Request $request)
    {
        self::authorize();
        global $wp_roles;
        $page = $request->query->has('page') ? intval($request->get('page')) : 1;
        $page_size = 10;
        $offset = ($page - 1) * $page_size;
        $search_keyword = sanitize_text_field($request->get('s'));
        $selected_role = sanitize_text_field($request->get('role'));
        $users_query = User::with('enrollments.product', 'utm_log');

        if (!empty($selected_role)) {
            $users_query->orWhereIn('ID', function (Builder $builder) use ($selected_role) {
                $builder->from('usermeta')
                    ->select('user_id')
                    ->where('meta_key', 'lo7l_capabilities')
                    ->where('meta_value', 'like', '%' . $selected_role . '%');
            });
        } elseif (is_numeric($search_keyword) && strlen($search_keyword) < 8) {
            $users_query->where('ID', $search_keyword);

        } elseif (!empty($search_keyword)) {
            $users_query
                ->Where('user_email', 'like', '%' . $search_keyword . '%')
                ->orWhere('display_name', 'like', '%' . $search_keyword . '%')
                ->orWhereIn('ID', function (Builder $builder) use ($search_keyword) {
                    $builder->from('usermeta')
                        ->select('user_id')
                        ->where('meta_key', 'u_mobile')
                        ->where('meta_value', 'like', '%' . $search_keyword . '%');
                });
        }
        $users_query->latest('user_registered');

        $paginator = new Pagination($users_query->count(), $page_size, $page);
        $users_query->take($page_size)->offset($offset);
        $users = $users_query->get();
        $roles = collect($wp_roles->role_names)->map(function ($item, $key) {
            return ['id' => $key, 'name' => $item];
        })->values()->toArray();
        $current_user = AuthWeb::user();
        return ResponseFactory::view('app.customers.users.index', compact('users', 'roles', 'paginator', 'current_user'));
    }
}

<?php

namespace App\Modules\LMS\Http\Controllers\API\V1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController extends Controller
{

    public function teachersList(Request $request)
    {
        $users = get_users(['role__in' => ['teacher']]);
        $teachers = array_map(function ($user) {
            $userStr = sprintf("%s : %s", $user->data->display_name, $user->data->user_email);
            return [
                'id' => $user->ID,
                'name' => $userStr,
                'text' => $userStr,
            ];
        }, $users);
        return ResponseFactory::json($teachers);
    }

    public function usersList(Request $request)
    {
        $query = (isset($_GET['query']) && !empty($_GET['query'])) ? $_GET['query'] : '!!!';

        if(strlen($query) < 3)
            ResponseFactory::json([]);

        $users = self::searchUsers($query);
        $result = array_map(function ($user) {
            $userStr = sprintf("%s  :  %s", $user->display_name, $user->user_email);
            return [
                'id' => $user->ID,
                'name' => $userStr,
                'text' => $userStr,
                'email' => $user->user_email
            ];
        }, $users);
        return ResponseFactory::json($result);
    }

    private static function searchUsers($query)
    {
        global $wpdb;
        $query = esc_attr($query);
        $users = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}users WHERE display_name LIKE '%$query%' OR user_email LIKE '%$query%'");
        return $users;
    }
}

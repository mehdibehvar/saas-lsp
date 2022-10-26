<?php

namespace Modules\User\Http\Controllers\Web;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UsersController extends Controller
{
    private static function authorize()
    {
        authorize(['manage_users','manage_orders','use_crm']);
    }

    public function list(Request $request): Response
    {
        self::authorize();
        global $wp_roles;
        $page = $request->query->has('page') ? intval($request->get('page')) : 1;
        $page_size = 10;
        $offset = ($page - 1) * $page_size;
        $search_keyword = sanitize_text_field($request->get('s'));
        $selected_role = sanitize_text_field($request->get('role'));
        $users_query = User::with('enrollments.product','utm_log');

        if (!empty($selected_role)) {
            $users_query->orWhereIn('ID', function (Builder $builder) use ($selected_role) {
                $builder->from('usermeta')
                    ->select('user_id')
                    ->where('meta_key', 'lo7l_capabilities')
                    ->where('meta_value', 'like', '%' . $selected_role . '%');
            });
        }elseif (is_numeric($search_keyword) && strlen($search_keyword) < 8) {
            $users_query->where('ID', $search_keyword);

        }elseif (!empty($search_keyword)) {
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
        $current_user = AuthService::user();
        return ResponseFactory::view('app.customers.users.index', compact('users', 'roles', 'paginator','current_user'));
    }

    public function createNewUser(Request $request): Response
    {
        $task_id = $request->get('task_id');
        $fullname = $request->get('fullname');
        $email = $request->get('email');
        $mobile = $request->get('mobile');
        $check = $request->get('check',0);
        $sendInfos = $request->get('send-infos');
        $mobileVerified = $request->get('mobile-verified');

        if(!$check)
            return ResponseFactory::ajax('برای ایجاد اکانت باید با ایشان هماهنگ کنید.', 403);

        if(!Validation::is_valid_fullname($fullname))
            return ResponseFactory::ajax('نام کامل و دقیق وارد نمایید', 403);

        if(!Validation::is_valid_email($email))
            return ResponseFactory::ajax('ایمیل وارد شده اشتباه است', 403);

        if(!$mobileVerified || !Validation::is_valid_mobile(ltrim($mobile,'+')))
            return ResponseFactory::ajax('شماره موبایل ضروری است و باید فعال بودن آن را تایید نمایید', 403);

        if(AuthService::user_email_exists($email))
            return ResponseFactory::ajax('یک کاربر با این ایمیل در سایت وجود دارد.', 403);

        if(AuthService::user_mobile_exists($mobile))
            return ResponseFactory::ajax('یک کاربر با این موبایل در سایت وجود دارد.', 403);

        $password = generateRandomString(4,true).rand(1000,9999);
        $data = ['fullname' => $fullname,'email' => $email,'password' => $password];
        $user_id = AuthService::register($data,0);
        $user = User::find($user_id);
        $user->verifyMobileNumber($mobile);

        $task = Task::find($task_id);
        $task->user_id = $user->ID;
        $task->save();

        if($sendInfos){
            SmsService::queueInstantly($mobile,'auth-info',[$user->firstname,$user->user_email,$password]);
        }
        $copyText = "<textarea class='uita'>سلام دوست عزیز\nبرای ورود به سون لرن از ایمیل و پسورد زیر استفاده کنید\n$user->user_email\n$password\n\nhttps://7Learn.com</textarea>";
        return ResponseFactory::ajax("ثبت نام ایشان انجام شد.<br>در واتساپ یا تلگرام متن زیر را برای ایشان ارسال نمایید:<br>$copyText", 200);
    }
}

<?php

namespace Modules\User\Http\Controllers\API\V1;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Entities\User;

class UsersController extends Controller
{
    private static function authorize()
    {
//        authorize(['manage_users','manage_orders','use_crm']);
    }

    public function verifyMobile(Request $request)
    {
        self::authorize();

        $user = User::find(intval($request->request->get('user_id')));
        $mobile_number = $request->request->get('mobile_number');

        if (!empty($mobile_number) && !Validation::is_valid_mobile(ltrim($mobile_number, '+')))
            return ResponseFactory::json(['success' => false, 'message' => 'شماره موبایل وارد شده معتبر نمی باشد'], 400);

        if (!$user)
            return ResponseFactory::json(['success' => false, 'message' => 'کاربر نامعتبر است'], 400);

        $user->verifyMobileNumber($mobile_number);
        return ResponseFactory::json(['success' => true, 'message' => 'شماره موبایل کاربر با موفقیت فعال شد.']);
    }

    public function changePassword(Request $request): Response
    {
        self::authorize();

        $user = User::find(intval($request->request->get('user_id')));
        $newPassword = $request->request->get('password');
        $check = $request->request->get('check');

        if (!Validation::is_strong_password($newPassword))
            return ResponseFactory::json(['success' => false, 'message' => 'رمز انتخابی ضعیف است. (باید حداقل 8 حرف و شامل حروف و اعداد باشد)'], 400);

        if (!$check)
            return ResponseFactory::json(['success' => false, 'message' => 'تیک اطمینان انجام عملیات را نزده اید'], 400);


        wp_set_password($newPassword, $user->ID);
        AuthService::delete_activation_key($user->ID);

        return ResponseFactory::json(['success' => true, 'message' => 'با موفقیت انجام شد']);
    }

    public function changeEmail(Request $request): Response
    {
        self::authorize();

        $user = User::find(intval($request->request->get('user_id')));
        $newEmail = $request->request->get('email');
        $check = $request->request->get('check');

        if (!Validation::is_valid_email($newEmail))
            return ResponseFactory::json(['success' => false, 'message' => 'ایمیل وارد شده نامعتبر است'], 400);

        if (email_exists($newEmail))
            return ResponseFactory::json(['success' => false, 'message' => 'قبلا کاربری با این ایمیل در سایت وجود داشته است و امکان تغیر به این ایمیل وجود ندارد'], 400);

        if (!$check)
            return ResponseFactory::json(['success' => false, 'message' => 'تیک اطمینان انجام عملیات را نزده اید'], 400);


        wp_update_user(['ID' => $user->ID, 'user_email' => esc_attr($newEmail)]);
        AuthService::delete_activation_key($user->ID);

        return ResponseFactory::json(['success' => true, 'message' => 'با موفقیت انجام شد']);
    }


    public function setRoles(Request $request): Response
    {
        authorize(['administrator']);

        $user = User::find(intval($request->request->get('user_id')));
        $new_roles = (array)$request->request->get('roles');
        if (!$user)
            return ResponseFactory::json(['success' => false, 'message' => 'کاربر معتبر نیست.'], 400);

        if (empty($new_roles))
            return ResponseFactory::json(['success' => false, 'message' => 'حداقل یک نقش کاربری انتخاب نمایید'], 400);

        # prevent administrator role changes
        // $is_prevented = in_array('administrator',$user->roles) || in_array('administrator',$new_roles);
        // if($is_prevented)
        //     return  ResponseFactory::json(['success' => false,'message' => 'تغیرات نقش administrator از این فرم، امکانپذیر نیست'],400);

        $user->set_roles($new_roles);
        return ResponseFactory::json(['success' => true, 'message' => 'نقش های کاربری با موفقیت تغیر یافت']);

    }
}

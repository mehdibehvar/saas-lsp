<?php

namespace Modules\User\Http\Controllers\API\V1;

use App\Utilities\ResponseFactory;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Task;
use Modules\User\Entities\User;
use Modules\User\Http\Requests\API\V1\ChangePasswordRequest;
use Modules\User\Http\Requests\API\V1\VerifyMobileRequest;
use Modules\User\Http\Requests\Web\CreateNewRequest;
use Services\Notification\NotificationService;
use Services\User\AuthService\AuthDTO;
use Services\User\UserService;
use Symfony\Component\HttpFoundation\Response;

class UsersController extends Controller
{
    public function __construct(private UserService $authService, private NotificationService $notificationService, private Task $task)
    {
    }

    private static function authorize()
    {
//        authorize(['manage_users','manage_orders','use_crm']);
    }

    public function create(CreateNewRequest $request)
    {
        $task_id = $request->get('task_id');
        $check = $request->get('check', 0);
        $sendInfos = $request->get('send-infos');

        if (!$check)
            return ResponseFactory::json('برای ایجاد اکانت باید با ایشان هماهنگ کنید.', 403);

        $authDTO = new AuthDTO();
        $authDTO->mobile = $request->get('mobile');
        $authDTO->fullName = $request->get('fullname');
        $authDTO->email = $request->get('email');
        $user = $this->authService->register($authDTO);
        $user->verifyMobileNumber($authDTO->getMobile());

        $this->task::find($task_id)->assignUserId($user->id);

        if ($sendInfos) {
            $sentSMS = $this->notificationService->sendSMS($authDTO->getMobile(), [
                $user->firstname,
                $user->email,
                $user->password
            ], 'auth-info');
        }
        $copyText = "<textarea class='uita'>سلام دوست عزیز\nبرای ورود به سون لرن از ایمیل و پسورد زیر استفاده کنید\n$user->user_email\n$user->password\n\nhttps://7Learn.com</textarea>";
        return ResponseFactory::json("ثبت نام ایشان انجام شد.<br>در واتساپ یا تلگرام متن زیر را برای ایشان ارسال نمایید:<br>$copyText", Response::HTTP_OK);
    }
    public function verifyMobile(VerifyMobileRequest $request)
    {
        self::authorize();

        $user = User::find(intval($request->request->get('user_id')));
        $mobile_number = $request->request->get('mobile_number');

        $user->verifyMobileNumber($mobile_number);
        return ResponseFactory::json(['success' => true, 'message' => 'شماره موبایل کاربر با موفقیت فعال شد.']);
    }

    public function changePassword(Request $request)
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

    public function changeEmail(ChangePasswordRequest $request)
    {
        self::authorize();

        $user = User::find(intval($request->request->get('user_id')));
        $newEmail = $request->request->get('email');
        $check = $request->request->get('check');

        if (User::findByEmail($newEmail))
            return ResponseFactory::json(['success' => false, 'message' => 'قبلا کاربری با این ایمیل در سایت وجود داشته است و امکان تغیر به این ایمیل وجود ندارد'], 400);

        if (!$check)
            return ResponseFactory::json(['success' => false, 'message' => 'تیک اطمینان انجام عملیات را نزده اید'], 400);


        wp_update_user(['ID' => $user->ID, 'user_email' => esc_attr($newEmail)]);
        AuthService::delete_activation_key($user->ID);

        return ResponseFactory::json(['success' => true, 'message' => 'با موفقیت انجام شد']);
    }

    public function setRoles(Request $request)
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

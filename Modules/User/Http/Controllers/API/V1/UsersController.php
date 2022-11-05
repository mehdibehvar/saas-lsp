<?php

namespace Modules\User\Http\Controllers\API\V1;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Task;
use Modules\User\Entities\User;
use Modules\User\Http\Requests\API\V1\ChangeEmailRequest;
use Modules\User\Http\Requests\API\V1\ChangePasswordRequest;
use Modules\User\Http\Requests\API\V1\SetRolesRequest;
use Modules\User\Http\Requests\API\V1\VerifyMobileRequest;
use Modules\User\Http\Requests\Web\CreateNewRequest;
use Services\Notification\NotificationService;
use Services\User\UserService;
use Services\Validation\ValidationService;
use Symfony\Component\HttpFoundation\Response;

class UsersController extends Controller
{
    public function __construct(private readonly UserService         $userService,
                                private readonly NotificationService $notificationService,
                                private readonly ValidationService   $validationService,
                                private readonly Task                $task)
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
            return ResponseFactory::json('برای ایجاد اکانت باید با ایشان هماهنگ کنید.', Response::HTTP_FORBIDDEN);

        $user = $this->userService->extractRegisterDataFromRequest($request)->register();
        $authDTO = $this->userService->getAuthDTO();
        $user->verifyMobileNumber($authDTO->getMobile());

        $this->task::find($task_id)->assignUserId($user->id);

        if ($sendInfos) {
            $sentSMS = $this->notificationService->sendSMS($authDTO->getMobile(), [
                $user->firstname,
                $user->email,
                $user->password
            ], 'auth-info');
        }

        $copyText = "<textarea class='uita'>سلام دوست عزیز\nبرای ورود به سون لرن از ایمیل و پسورد زیر استفاده کنید\n$user->email\n$user->password\n\nhttps://7Learn.com</textarea>";
        return ResponseFactory::json("ثبت نام ایشان انجام شد.<br>در واتساپ یا تلگرام متن زیر را برای ایشان ارسال نمایید:<br>$copyText", Response::HTTP_OK);
    }

    public function verifyMobile(VerifyMobileRequest $request)
    {
//        self::authorize();
        $user = User::find(intval($request->get('user_id')));
        $mobileNumber = $request->get('mobile_number');

        $user->verifyMobileNumber($mobileNumber);
        return ResponseFactory::json('شماره موبایل کاربر با موفقیت فعال شد.', Response::HTTP_OK);
    }

    public function changePassword(ChangePasswordRequest $request)
    {
//        self::authorize();
        $user = User::find($request->get('user_id'));
        $newPassword = $request->get('password');
        $check = $request->request->get('check');

        if (!$check)
            return ResponseFactory::json('تیک اطمینان انجام عملیات را نزده اید', Response::HTTP_FORBIDDEN);


        $user->updatePassword($newPassword);
        $this->userService->deleteActivationKey($user->id);

        return ResponseFactory::json('با موفقیت انجام شد', Response::HTTP_OK);
    }

    public function changeEmail(ChangeEmailRequest $request)
    {
//        self::authorize();
        $user = User::find(intval($request->get('user_id')));
        $newEmail = $request->get('email');
        $check = $request->get('check');

        if (!$check)
            return ResponseFactory::json('تیک اطمینان انجام عملیات را نزده اید', Response::HTTP_FORBIDDEN);

        $user->updateEmail($newEmail);
        $this->userService->deleteActivationKey($user->id);

        return ResponseFactory::json('با موفقیت انجام شد', Response::HTTP_OK);
    }

    public function setRoles(SetRolesRequest $request)
    {
//        authorize(['administrator']);
        $user = User::find($request->get('user_id'));
        $new_roles = (array)$request->get('roles');

        if (empty($new_roles))
            return ResponseFactory::json('حداقل یک نقش کاربری انتخاب نمایید', Response::HTTP_NOT_ACCEPTABLE);

        $user->setRoles($new_roles);
        return ResponseFactory::json('نقش های کاربری با موفقیت تغیر یافت', Response::HTTP_OK);
    }
}

<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\User\Facades\UserService;
use App\Core\General\Services\Authentication\AuthenticationService;
use App\Core\General\Services\Authentication\Enums\AuthType;
use App\Core\General\Services\Notification\Notification;
use App\Core\General\Services\Notification\NotificationServiceType;
use App\Core\General\Utilities\ResponseFactory;
use App\Core\User\Entities\User;
use App\Core\User\Http\Requests\API\V1\ChangeEmailRequest;
use App\Core\User\Http\Requests\API\V1\ChangePasswordRequest;
use App\Core\User\Http\Requests\API\V1\SetRolesRequest;
use App\Core\User\Http\Requests\API\V1\VerifyMobileRequest;
use App\Core\User\Http\Requests\Web\CreateNewRequest;
use Illuminate\Routing\Controller;
use App\Modules\BPM\Entities\Task;
use Symfony\Component\HttpFoundation\Response;

class UsersController extends Controller
{

    public function __construct(private readonly AuthenticationService $authenticationService,
                                private readonly Notification          $notificationService,
                                private readonly Task                  $task)
    {
        $this->authenticationService->setAuthType(AuthType::from(config('user.authentication_method')));
    }

    public function create(CreateNewRequest $request)
    {
        UserService::forbidIfUserDoesNotThePermissions(['manage_users', 'manage_orders', 'use_crm']);

        $task_id = $request->get('task_id');
        $check = $request->get('check', 0);
        $sendInfos = $request->get('send-infos');

        if (!$check)
            return ResponseFactory::json('برای ایجاد اکانت باید با ایشان هماهنگ کنید.', Response::HTTP_FORBIDDEN);

        $userData = [
            'mobile' => $request->get('mobile'),
            'fullname' => $request->get('fullname'),
            'email' => $request->get('email'),
        ];
        $user = $this->userService->registerUserWithCustomData($userData);
        $user->verifyMobile()->save();
        $this->task::find($task_id)->assignUserId($user->id);

        if ($sendInfos) {
            $this->notificationService->setNotificationType(NotificationServiceType::Sms->value);
            $sentSMS = $this->notificationService->send($userData['mobile'], [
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
        $user = User::find(intval($request->get('user_id')));
        if ($user->mobile != $request->get('mobile')) {
            return ResponseFactory::json('شماره موبایل برای این کاربر نیست', Response::HTTP_FORBIDDEN);
        }
        $user->verifyMobile()->save();
        return ResponseFactory::json('شماره موبایل کاربر با موفقیت فعال شد.', Response::HTTP_OK);
    }

    public function changePassword(ChangePasswordRequest $request)
    {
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
        $user = User::find($request->get('user_id'));
        $newRoles = (array)$request->get('roles');

        if (empty($newRoles))
            return ResponseFactory::json('حداقل یک نقش کاربری انتخاب نمایید', Response::HTTP_NOT_ACCEPTABLE);

        $user->setRoles($newRoles);
        return ResponseFactory::json('نقش های کاربری با موفقیت تغیر یافت', Response::HTTP_OK);
    }
}

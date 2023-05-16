<?php

namespace App\Core\User\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Core\User\Validators\CreateUserValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Access\Entities\Role;
use App\Core\User\Entities\User;
use App\Core\User\Http\Filters\UsersFilter;
use App\Core\User\Notifications\UserRegistrationSMSNotification;
use App\Core\User\Validators\UpdatePasswordValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Exception;

class UserController extends Controller
{
    public function me(Request $request)
    {
        return WebResponse::view('modules.me.profile.base');
    }

    public function list(Request $request)
    {
        $usersFilter = new UsersFilter();
//        $usersFilter->with(['enrollments.product']);

        $paginatePerPage = $request->get('paginate_per_page') ?? config('pagination.default_per_page');

        $users = $usersFilter
            ->role($request->get('role'))
            ->search($request->get('s'))
            ->paginate($paginatePerPage);

        $roles = Role::all();

        return WebResponse::view('modules.core.user.list', compact('users', 'roles'));
    }

    public function create(Request $request)
    {
        $createUserValidator = CreateUserValidator::validateOrFail($request->all());

        try {
            if ($createUserValidator->get('got_acceptance_to_create_user') != 'on') {
                return JsonResponse::forbidden('لطفا تیک "با ایشان برای ساخت اکانت کاربری هماهنگ کردم" بزنید');
            }

            $generatedRandomPassword = User::generateRandomPassword();
            $createdUser = User::create([
                'real_name' => $createUserValidator->get('real_name'),
                'mobile' => $createUserValidator->get('mobile'),
                'email' => $createUserValidator->get('email'),
                'code' => User::generateCode(),
                'password' => Hash::make($generatedRandomPassword),
            ]);

            if (!$createdUser) {
                return JsonResponse::unprocessableEntity('کاربر ایجاد نشد');
            }

            if ($createUserValidator->get('send_login_info')) {
                NotificationService::setNotificationType(NotificationServiceType::Sms)->send($createdUser, new UserRegistrationSMSNotification([
                    'email' => $createdUser->email,
                    'password' => $generatedRandomPassword,
                ]));
            }
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity('لطفا مجددا تلاش نمیاید');
        }

        return JsonResponse::success('کاربر ایجاد شد');
    }

    public function loginAsAnotherUser(Request $request, User $user)
    {
        if (!UserService::user()) {
            return WebResponse::redirectFailed(route('auth.login'));
        }
        session()->put('login_as_yourself', UserService::user()->id);

        Auth::logout();

        UserService::loginUsingId($user->id);

        return redirect()->back();
    }

    public function loginAsYourself(Request $request)
    {
        if (session()->has('login_as_yourself')) {
            Auth::logout();

            UserService::loginUsingId(session()->get('login_as_yourself'));

            session()->forget('login_as_yourself');
        }

        return redirect()->back();
    }

    public function updatePassword(Request $request)
    {
        $updatePasswordValidator = UpdatePasswordValidator::validateOrFail($request->all());
        $currentUser = UserService::user();

        $currentUser->password = Hash::make($updatePasswordValidator->get('password'));
        $currentUser->save();

        return JsonResponse::success('رمزعبور بروزرسانی شد');
    }
}

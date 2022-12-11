<?php

namespace Core\User\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Core\User\Validators\CreateUserValidator;
use App\Services\Facades\NotificationService;
use App\Services\Notification\NotificationServiceType;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\Access\Entities\Role;
use Core\User\Entities\User;
use Core\User\Http\Filters\UsersFilter;
use Core\User\Notifications\UserRegistrationSMSNotification;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function list(Request $request)
    {
//        UserService::loginUsingId(5);
        $usersFilter = new UsersFilter();
//        $usersFilter->with(['enrollments.product']);

        $paginatePerPage = $request->get('paginate_per_page') ?? config('pagination.default_per_page');

        $users = $usersFilter
            ->role($request->get('role'))
            ->search($request->get('s'))
            ->paginate($paginatePerPage);

        $roles = Role::all();

        return app_view('module.core.user.list', compact('users', 'roles'));
    }

    public function create(Request $request)
    {
        $createUserValidator = CreateUserValidator::validateOrFail($request->all());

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

        return JsonResponse::success('کاربر ایجاد شد');
    }

    public function loginAsAnotherUser(Request $request, User $user)
    {
        if (!UserService::user()) {
            return WebResponse::redirectFailed(route('auth.login'));
        }
        session()->put('login_as_yourself', UserService::user()->id);

        UserService::logout();

        UserService::loginUsingId($user->id);

        return WebResponse::redirect('core.user.list');
    }

    public function loginAsYourself(Request $request)
    {
        if (session()->has('login_as_yourself')) {
            UserService::logout();

            UserService::loginUsingId(session()->get('login_as_yourself'));

            session()->forget('login_as_yourself');
        }

        return WebResponse::redirect('core.user.list');
    }
}

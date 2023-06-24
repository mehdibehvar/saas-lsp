<?php

namespace App\Core\User\Http\Controllers;

use App\Core\Access\Events\UserPositionUpdated;
use App\Core\User\Facades\UserService;
use App\Core\User\Validators\CreateUserValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Access\Entities\Role;
use App\Core\User\Entities\User;
use App\Core\User\Http\Filters\UsersFilter;
use App\Core\User\Notifications\UserRegistrationSMSNotification;
use App\Core\User\Validators\UpdatePasswordValidator;
use App\Core\User\Validators\UpdateUserInfoValidator;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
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
        $positions = Position::all();

        return WebResponse::view('modules.core.user.list', compact('users', 'roles', 'positions'));
    }

    public function create(Request $request)
    {
        $createUserValidator = CreateUserValidator::validateOrFail($request->all());

        try {
            if ($createUserValidator->get('got_acceptance_to_create_user') != 'on') {
                return JsonResponse::forbidden('لطفا تیک "با ایشان برای ساخت اکانت کاربری هماهنگ کردم" بزنید');
            }

            $password = $createUserValidator->get('password') ?? User::generateRandomPassword();

            $createdUser = User::create([
                'real_name' => $createUserValidator->get('real_name'),
                'display_name' => $createUserValidator->get('real_name'),
                'mobile' => $createUserValidator->get('mobile'),
                'email' => $createUserValidator->get('email'),
                'password' => Hash::make($password),
            ]);

            if (!$createdUser) {
                return JsonResponse::unprocessableEntity('کاربر ایجاد نشد');
            }

            if ($createUserValidator->get('mobile_verified')) {
                $createdUser->verifyMobile()->save();
            }

            if ($createUserValidator->get('email_verified')) {
                $createdUser->verifyEmail()->save();
            }

            if ($createUserValidator->get('position')) {
                $this->addPositionToUser($createdUser, $createUserValidator->get('position'));
            }

            if ($createUserValidator->get('send_login_info')) {
                $createdUser->notify(new UserRegistrationSMSNotification($createUserValidator->get('mobile'), $password));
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

        try {
            $currentUser = UserService::user();

            $currentUser->password = Hash::make($updatePasswordValidator->get('password'));
            $currentUser->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('رمزعبور بروزرسانی شد');
    }

    public function updateInfo(Request $request)
    {
        $updateUserInfoValidator = UpdateUserInfoValidator::validateOrFail($request->all());
        $currentUser = UserService::user();

        try {
            $currentUser->update([
                'real_name' => $updateUserInfoValidator->get('real_name'),
                'display_name' => $updateUserInfoValidator->get('display_name'),
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::badRequest($exception->getMessage());
        }

        return JsonResponse::success('ذخیره شد');
    }

    private function addPositionToUser(User $user, string $position)
    {
        Employee::create([
            'user_id' => $user->id,
            'full_name' => $user->real_name,
            'salary' => 0,
            'contract_type' => 'full_time',
            'status' => 'hired',
            'position_id' => $position
        ]);
        UserPositionUpdated::dispatch($user->id, Position::find($position)->roles);
    }
}

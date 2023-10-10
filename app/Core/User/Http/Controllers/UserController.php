<?php

namespace App\Core\User\Http\Controllers;

use App\Core\Access\Events\UserPositionUpdated;
use App\Core\User\Facades\UserService;
use App\Core\User\Jobs\CompleteImportUsers;
use App\Core\User\Services\ImportUserService;
use App\Core\User\Validators\CreateUserValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Access\Entities\Role;
use App\Core\User\Entities\User;
use App\Core\User\Http\Filters\UsersFilter;
use App\Core\User\Notifications\UserRegistrationSMSNotification;
use App\Core\User\Validators\ImportUsersValidator;
use App\Core\User\Validators\UpdateEmailDirectlyValidator;
use App\Core\User\Validators\UpdateMobileDirectlyValidator;
use App\Core\User\Validators\UpdatePasswordDirectlyValidator;
use App\Core\User\Validators\UpdatePasswordValidator;
use App\Core\User\Validators\UpdatePositionValidator;
use App\Core\User\Validators\UpdateUserInfoValidator;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use League\Csv\UnavailableStream;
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

        $paginatePerPage = $request->get('paginate_per_page') ?? config('pagination.default_per_page');

        $users = $usersFilter
            ->orderByDesc('created_at')
            ->role($request->get('role'))
            ->search($request->get('s'))
            ->paginate($paginatePerPage);

        $roles = Role::all();
        $positions = Position::all();

        return WebResponse::view('modules.core.user.list', compact('users', 'roles', 'positions'));
    }

    public function create(Request $request)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', $request->get('mobile'))
            ]);
        }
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
        $updatePasswordValidator = UpdatePasswordValidator::fromRequest($request->all());
        if ($updatePasswordValidator->hasErrors() or $updatePasswordValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($updatePasswordValidator->errorsForApi()[0]);
        }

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

    public function updatePosition(Request $request)
    {
        $updatePositionValidator = UpdatePositionValidator::validateOrFail($request->all());

        $position = Position::find($updatePositionValidator->get('position_id'));
        $user = User::find($updatePositionValidator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر نقش کاربری این کاربر وجود ندارد');
        }

        $userAsEmployee = Employee::where('user_id', $user->id)->first();
        if ($userAsEmployee) {
            $userAsEmployee->update([
                'position_id' => $position->id,
            ]);
            $userAsEmployee->save();
            UserPositionUpdated::dispatch($updatePositionValidator->get('user_id'), $position->roles);
        } else {
            $this->addPositionToUser($user, $position->id);
        }

        return JsonResponse::success('نقش کاربری تغییر یافت');
    }

    public function updateMobileDirectly(Request $request)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', $request->get('mobile'))
            ]);
        }
        $updateMobileDirectlyValidator = UpdateMobileDirectlyValidator::validateOrFail($request->all());

        $user = User::find($updateMobileDirectlyValidator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر شماره موبایل این کاربر وجود ندارد');
        }

        $user->mobile = $updateMobileDirectlyValidator->get('mobile');
        $user->verifyMobile();
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updatePasswordDirectly(Request $request)
    {
        $updatePasswordDirectly = UpdatePasswordDirectlyValidator::validateOrFail($request->all());

        $user = User::find($updatePasswordDirectly->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر رمز عبور این کاربر وجود ندارد');
        }

        $user->password = Hash::make($updatePasswordDirectly->get('password'));
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updateEmailDirectly(Request $request)
    {
        $updateEmailDirectly = UpdateEmailDirectlyValidator::validateOrFail($request->all());

        $user = User::find($updateEmailDirectly->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر ایمیل این کاربر وجود ندارد');
        }

        $user->email = $updateEmailDirectly->get('email');
        $user->verifyEmail();
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    private function addPositionToUser(User $user, string $positionId)
    {
        Employee::create([
            'user_id' => $user->id,
            'full_name' => $user->real_name,
            'salary' => 0,
            'contract_type' => 'full_time',
            'status' => 'hired',
            'position_id' => $positionId
        ]);

        UserPositionUpdated::dispatch($user->id, Position::find($positionId)->roles);
    }

    public function importFrom()
    {
        $availablePositions = Position::query()->whereIn('name_en', ['user', 'employee'])->get();
        return WebResponse::view('modules.core.user.import-form', compact('availablePositions'));
    }

    /**
     * @throws UnavailableStream
     * @throws \League\Csv\Exception
     */
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv']);
        $importUserService = ImportUserService::make($request->all());
        $users = $importUserService->getUsers();
        ImportUsersValidator::validateOrFail(compact('users'));
        $position = Position::query()->where('name_en', $request->get('position') ?? 'user')->firstOrFail();
        foreach ($users as $user) CompleteImportUsers::dispatch($user, $position);
        return redirect()->route('core.user.import')->with('message', sprintf('%s کاربر با موفقیت در صف ایمپورت قرار گرفت و به زودی ایمپورت میشوند.', sizeof($users)));
    }

    public function updateVerificationInfo(Request $request)
    {
        $user = User::find($request->get('user_id'));

        if ($request->has('mobile_verified'))
            $user->verifyMobile();

        if ($request->has('email_verified'))
            $user->verifyEmail();

        $user->save();

        return JsonResponse::success('ذخیره شد');
    }

    public function updateNameDirectly(Request $request)
    {
        $user = User::find($request->get('user_id'));

        if ($request->has('real_name'))
            $user->real_name = $request->get('real_name');

        if ($request->has('display_name'))
            $user->display_name = $request->get('display_name');

        $user->save();

        return JsonResponse::success('ذخیره شد');
    }
}

<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Http\Controllers;

use App\Core\General\Utilities\StringUtility;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Filters\UsersFilter;
use App\Core\User\Jobs\CompleteImportUsers;
use App\Core\User\Notifications\UserRegistrationSMSNotification;
use App\Core\User\Services\Avatar\Avatar;
use App\Core\User\Services\ImportUserService;
use App\Core\User\Validators\API\UpdateMobileNumberValidator;
use App\Core\User\Validators\CreateUserValidator;
use App\Core\User\Validators\ImportUsersValidator;
use App\Core\User\Validators\UpdateEmailDirectlyValidator;
use App\Core\User\Validators\UpdateMobileDirectlyValidator;
use App\Core\User\Validators\UpdatePasswordDirectlyValidator;
use App\Core\User\Validators\UpdatePasswordValidator;
use App\Core\User\Validators\UpdateUserInfoValidator;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use League\Csv\UnavailableStream;

class UserController extends Controller
{
    public function __construct(
        private MediaService $mediaService
    ) {
    }

    public function me(Request $request)
    {
        return WebResponse::view('modules.me.profile.base');
    }

    public function list(Request $request)
    {
        $paginatePerPage = $request->get('paginate_per_page') ?? config('pagination.default_per_page');
        $users           = (new UsersFilter())
            ->with([
                'employee',
                'employee.position',
                'addresses',
                'addresses.country',
                'addresses.city',
                'addresses.province',
                'media',
            ])
            ->orderByDesc('created_at')
            ->role($request->get('role'))
            ->search($request->get('s'))
            ->paginate($paginatePerPage)
        ;

        $positions = Position::all();

        return WebResponse::view(
            'modules.core.user.list',
            compact('users', 'positions')
        );
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');

        $data = User::query()
            ->with('media')
            ->search($searchKey)
            ->select(['id', 'avatar_url', 'display_name', 'mobile', 'email'])
            ->paginate((int) $request->get('p', config('pagination.default_per_page')))
        ;

        return JsonResponse::success('', compact('data'));
    }

    public function create(Request $request, Employee $employee, Avatar $avatar)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => StringUtility::transformMobile($request->get('mobile')),
            ]);
        }
        $validator = CreateUserValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'real_name', 'real_name', 'mobile',
            'email', 'position_id', 'other_positions',
        ]);
        $password = $validator->get('password', User::generateRandomPassword());

        /** @var User $user */
        $createdUser = User::new($data);

        if ($validator->get('mobile_verified')) {
            $createdUser->verifyMobile();
        }
        if ($validator->get('email_verified')) {
            $createdUser->verifyEmail();
        }
        $createdUser->save();

        if ($validator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $validator->get('unique_id'),
                entityId: $createdUser->id,
                entityType: 'users'
            ));
        }

        event(new UserRegistered($createdUser));

        $employeeService = new EmployeeService($createdUser, EmployeeDTO::fromRequest($request));
        $employeeService->save();
        if ($validator->get('send_login_info')) {
            $createdUser->notify(new UserRegistrationSMSNotification($data['mobile'], $password));
        }
        //        $avatar->setAfterResponse($createdUser);

        return JsonResponse::success('کاربر ایجاد شد');
    }

    public function loginAsAnotherUser(Request $request, User $user)
    {
        if (!Auth::user()) {
            return WebResponse::redirect('auth.login');
        }
        session()->put('login_as_yourself', Auth::user()->id);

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
        $validator = UpdatePasswordValidator::fromRequest($request->all());
        if ($validator->hasErrors() || $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $currentUser = Auth::user();

            $currentUser->password = Hash::make($validator->get('password'));
            $currentUser->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('رمزعبور بروزرسانی شد');
    }

    public function updateInfo(Request $request)
    {
        $updateUserInfoValidator = UpdateUserInfoValidator::validateOrFail($request->all());
        $currentUser = Auth::user();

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

    public function updateMobile(Request $request)
    {
        $validator = UpdateMobileNumberValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $currentUser = UserService::user();

            $meta                    = $currentUser->meta;
            $meta['mobile_verified'] = false;
            $currentUser->mobile     = StringUtility::transformMobile($validator->get('input'));
            $currentUser->meta       = $meta;
            $currentUser->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('شماره موبایل بروزرسانی شد');
    }

    public function updateMobileDirectly(Request $request)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => StringUtility::transformMobile($request->get('mobile')),
            ]);
        }
        $validator = UpdateMobileDirectlyValidator::validateOrFail($request->all());

        $user = User::query()
            ->find($validator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر شماره موبایل این کاربر وجود ندارد');
        }

        $user->mobile = $validator->get('mobile');
        $user->verifyMobile();
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updatePasswordDirectly(Request $request)
    {
        $validator = UpdatePasswordDirectlyValidator::validateOrFail($request->all());

        $user = User::query()
            ->find($validator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر رمز عبور این کاربر وجود ندارد');
        }

        $user->password = Hash::make($validator->get('password'));
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function updateEmailDirectly(Request $request)
    {
        $validator = UpdateEmailDirectlyValidator::validateOrFail($request->all());

        $user = User::query()
            ->find($validator->get('user_id'));

        if ($user->hasPosition('platform_owner')) {
            return JsonResponse::badRequest('امکان تغییر ایمیل این کاربر وجود ندارد');
        }

        $user->email = $validator->get('email');
        $user->verifyEmail();
        $user->save();

        return JsonResponse::success('بروزرسانی شد');
    }

    public function importFrom()
    {
        $availablePositions = Position::query()
            ->whereIn('name_en', ['user', 'employee'])
            ->get();

        return WebResponse::view(
            'modules.core.user.import-form',
            compact('availablePositions')
        );
    }

    /**
     * @throws UnavailableStream
     * @throws \League\Csv\Exception|\App\Core\General\Contracts\Exceptions\ValidateException
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv',
        ]);
        $importUserService = ImportUserService::make($request->all());
        $users             = $importUserService->getUsers();
        ImportUsersValidator::validateOrFail(compact('users'));
        $position = Position::query()
            ->where('name_en', $request->get('position') ?? 'user')
            ->firstOrFail();
        foreach ($users as $user) {
            CompleteImportUsers::dispatch($user, $position);
        }

        return redirect()
            ->route('core.user.import')
            ->with(
                'message',
                sprintf('%s کاربر با موفقیت در صف ایمپورت قرار گرفت و به زودی ایمپورت میشوند.', \count($users))
            );
    }

    public function updateVerificationInfo(Request $request)
    {
        $user = User::query()
            ->find($request->get('user_id'));

        if ($request->has('mobile_verified')) {
            $user->verifyMobile();
        }

        if ($request->has('email_verified')) {
            $user->verifyEmail();
        }

        $user->save();

        return JsonResponse::success('ذخیره شد');
    }

    public function updateNameDirectly(Request $request)
    {
        $user = User::query()
            ->find($request->get('user_id'));

        if ($request->has('real_name')) {
            $user->real_name = $request->get('real_name');
        }

        if ($request->has('display_name')) {
            $user->display_name = $request->get('display_name');
        }

        $user->save();

        return JsonResponse::success('ذخیره شد');
    }
}

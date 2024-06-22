<?php

declare(strict_types=1);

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

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\StringUtility;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Http\Filters\UsersFilter;
use App\Core\User\Jobs\CompleteImportUsers;
use App\Core\User\Notifications\UserRegistrationSMSNotification;
use App\Core\User\Services\Avatar\Avatar;
use App\Core\User\Services\ImportUserService;
use App\Core\User\Validators\CreateUserValidator;
use App\Core\User\Validators\ImportCsvValidator;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct(
        private MediaService $mediaService
    ) {
    }

    public function getProfile(Request $request)
    {
        return WebResponse::view('modules.me.profile.base');
    }

    public function list(Request $request)
    {
        $paginatePerPage = $request->get('paginate_per_page') ?? config('pagination.default_per_page');
        $users = (new UsersFilter())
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
            ->paginate($paginatePerPage);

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
            ->paginate((int) $request->get('p', config('pagination.default_per_page')));

        return JsonResponse::success('', compact('data'));
    }

    public function create(Request $request, Employee $employee, Avatar $avatar)
    {
        ['data' => $data, 'password' => $password, 'validator' => $validator] = $this->validateCreateRequest($request);

        $createdUser = $this->createUser($data, $validator);
        $this->assignMediaToUser($validator, $createdUser);
        event(new UserRegistered($createdUser));

        $employeeService = new EmployeeService($createdUser, EmployeeDTO::fromRequest($request));
        $employeeService->save();

        $this->notifyUser($validator, $createdUser, $password);

        // $avatar->setAfterResponse($createdUser);

        return JsonResponse::success('کاربر ایجاد شد');
    }

    public function loginAsAnotherUser(Request $request, User $user)
    {
        if (! Auth::user()) {
            return WebResponse::redirect('auth.login');
        }
        session()->put('login_as_yourself', Auth::user()->id);

        Auth::logout();

        Auth::loginUsingId($user->id);

        return redirect()->back();
    }

    public function loginAsYourself(Request $request)
    {
        if (session()->has('login_as_yourself')) {
            Auth::logout();

            Auth::loginUsingId(session()->get('login_as_yourself'));

            session()->forget('login_as_yourself');
        }

        return redirect()->back();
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

    public function import(Request $request)
    {
        ImportCsvValidator::validateOrFail($request->all());
        $importUserService = ImportUserService::make($request->all());
        $users = $importUserService->getUsers();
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

    private function validateCreateRequest(Request $request): array
    {
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => StringUtility::transformMobile($request->get('mobile')),
            ]);
        }

        $validator = CreateUserValidator::validateOrFail($request->all());

        return [
            'data' => $validator->only([
                'real_name', 'real_name', 'mobile',
                'email', 'position_id', 'other_positions',
            ]),
            'password' => $validator->get('password', User::generateRandomPassword()),
            'validator' => $validator,
        ];
    }

    private function createUser(array $data, $validator): User
    {
        $user = User::new($data);
        if ($validator->get('mobile_verified')) {
            $user->verifyMobile();
        }
        if ($validator->get('email_verified')) {
            $user->verifyEmail();
        }
        $user->save();

        return $user;
    }

    private function assignMediaToUser($validator, User $user): void
    {
        if ($validator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $validator->get('unique_id'),
                entityId: $user->id,
                entityType: 'users'
            ));
        }
    }

    private function notifyUser($validator, User $user, $password): void
    {
        if ($validator->get('send_login_info')) {
            $user->notify(new UserRegistrationSMSNotification($validator->get('mobile'), $password));
        }
    }
}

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

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Core\User\Http\Filters\UsersFilter;
use App\Core\User\Jobs\CompleteImportUsers;
use App\Core\User\Services\ImportUserService;
use App\Core\User\Services\UserService;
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
        private readonly UserService $userService
    ) {
    }

    public function getProfile(Request $request)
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
            ->each(function (User $user) {
                $user->avatar_image_url = $user->avatar_image_url;
            })
        ;

        return JsonResponse::success('', compact('data'));
    }

    public function create(Request $request, Employee $employee)
    {
        list('data' => $data, 'password' => $password, 'validator' => $validator) = $this->userService->validateCreateRequest($request->all());

        $createdUser = $this->userService->createUser($data, $validator);
        $this->userService->assignMediaToUser($validator, $createdUser);
        event(new UserRegistered($createdUser));

        (new EmployeeService($createdUser))->save(EmployeeDTO::fromRequest($request));

        $this->userService->notifyUser($validator, $createdUser, (string) $password);

        return JsonResponse::success('کاربر ایجاد شد');
    }

    public function loginAsAnotherUser(Request $request, User $user)
    {
        if (!Auth::user()) {
            return WebResponse::redirect('auth.login');
        }
        session()->put('login_as_yourself', Auth::id());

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
            ->get()
        ;

        return WebResponse::view(
            'modules.core.user.import-form',
            compact('availablePositions')
        );
    }

    public function import(Request $request)
    {
        ImportCsvValidator::validateOrFail($request->all());
        $importUserService = ImportUserService::make($request->all());
        $users             = $importUserService->getUsers();
        $position          = Position::query()
            ->where('name_en', $request->get('position') ?? 'user')
            ->firstOrFail()
        ;
        foreach ($users as $user) {
            CompleteImportUsers::dispatch($user, $position);
        }

        return redirect()
            ->route('core.user.import')
            ->with(
                'message',
                \sprintf('%s کاربر با موفقیت در صف ایمپورت قرار گرفت و به زودی ایمپورت میشوند.', \count($users))
            );
    }
}

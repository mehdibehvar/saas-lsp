<?php

namespace Modules\User\Http\Controllers\Web;

use App\Utilities\ResponseFactory;
use Core\Notification\Notification;
use Core\Notification\NotificationService;
use Core\Notification\NotificationServiceType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\User\Entities\Role;
use Modules\User\Entities\User;
use modules\User\Notifications\UserRegistrationEmailNotification;
use Services\User\UserService;

class UsersController extends Controller
{
    public function __construct(private readonly UserService $userService)
    {
        $this->userService->canWithForbiddenPage(['manage_users', 'manage_orders', 'use_crm']);
    }

    public function list(Request $request)
    {
        $pageSize = 10;
        $selectedRole = $request->get('role');
        $searchKeyword = $request->get('s');
        $usersQuery = User::with('enrollments.product', 'utm_log');

        if (!empty($selectedRole)) {
            $usersQuery->whereJsonContains('roles', [$selectedRole]);
        } elseif (is_numeric($searchKeyword) && strlen($searchKeyword) < 8) {
            $usersQuery->where('id', $searchKeyword);
        } elseif (!empty($searchKeyword)) {
            $usersQuery
                ->Where('email', 'like', "%$searchKeyword%")
                ->orWhere('display_name', 'like', "%$searchKeyword%")
                ->orWhere('mobile', 'like', "%$searchKeyword%");
        }
        $usersQuery->latest('created_at');

        $users = $usersQuery->paginate($pageSize);
        $roles = Role::all()->pluck('name')->toArray();
        $currentUser = $this->userService->user();
        return ResponseFactory::theme('app.customers.users.index', compact('users', 'roles', 'currentUser'));
    }

    public function test()
    {
        $notification = new NotificationService();
        $notification->setNotificationType(NotificationServiceType::Email->value);
        $notification->send(User::first(), (new UserRegistrationEmailNotification([])));
    }
}

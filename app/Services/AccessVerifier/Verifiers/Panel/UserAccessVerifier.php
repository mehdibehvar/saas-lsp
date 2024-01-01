<?php

namespace App\Services\AccessVerifier\Verifiers\Panel;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UserAccessVerifier extends BaseVerifier
{
    private array $userAccessRoutes = [
        // Dashboard
        'dashboard',
        'redirect.dashboard',
        'dashboard.screen',
        'dashboard.pin',
        // Enrollment
        'me.enrollment.list',
        // User profile
        'me.profile',
        // Courses
        'course.chapters',
        'course.chapter',
        'course.start',
        'course.item',
        'course.complete-item',
    ];

    public function __construct(private ?string $guard = null)
    {
    }

    public function verify(Request $request): AccessResponse
    {
        if (
            setting('user_have_access_to_panel', false) &&
            $this->isRequestIn($request, $this->userAccessRoutes) &&
            $this->isCurrentUserAnSimpleUser()
        ) {
            return AccessResponse::allow();
        }

        return $this->next($request);
    }

    public function isCurrentUserAnSimpleUser(): bool
    {
        $user = UserService::user($this->guard);
        $isUserAnSimpleUser = Cache::get("user_{$user->id}_is_simple_user");
        if (null !== $isUserAnSimpleUser) {
            return $isUserAnSimpleUser;
        }

        $isUserAnSimpleUser = Employee::query()
            ->whereHas('position', function (Builder $query) {
                $query->where('name_en', '=', 'user')
                    ->orWhere('name_en', '=', 'employee');
            })
            ->where('user_id', $user->id)
            ->where(function (Builder $query) {
                $query->whereNull('ends_at')
                    ->orWhereDate('ends_at', '>', now());
            })
            ->where('status', '!=', EmployeeStatus::Exited)
            ->exists();

        $isUserAnSimpleUser && Cache::put(
            "user_{$user->id}_is_simple_user",
            $isUserAnSimpleUser,
            now()->addHour()
        );

        return $isUserAnSimpleUser;
    }
}

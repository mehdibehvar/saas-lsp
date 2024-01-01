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

class OfficialAccessVerifier extends BaseVerifier
{
    public function __construct(private ?string $guard = null)
    {
    }

    public function verify(Request $request): AccessResponse
    {
        if (!$this->isCurrentUserAnEmployee()) {
            $redirectTo = setting('user_have_access_to_panel', false) ? 'dashboard' : client_url();

            return AccessResponse::deny('شما دسترسی ندارید!', $redirectTo);
        }

        return $this->next($request);
    }

    private function isCurrentUserAnEmployee(): bool
    {
        $user = UserService::user($this->guard);
        $isUserAnEmployee = Cache::get("user_{$user->id}_is_employee");
        if (null !== $isUserAnEmployee) {
            return $isUserAnEmployee;
        }

        $isUserAnEmployee = Employee::query()
            ->whereHas('position', function (Builder $query) {
                $query
                    ->where('name_en', '!=', 'user')
                    ->where('name_en', '!=', 'employee');
            })
            ->where('user_id', $user->id)
            ->where(function (Builder $query) {
                $query->whereNull('ends_at')
                    ->orWhereDate('ends_at', '>', now());
            })
            ->where('status', '!=', EmployeeStatus::Exited)
            ->exists();

        $isUserAnEmployee && Cache::put(
            "user_{$user->id}_is_employee",
            $isUserAnEmployee,
            now()->addHour()
        );

        return $isUserAnEmployee;
    }
}

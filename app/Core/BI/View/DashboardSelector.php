<?php

namespace App\Core\BI\View;

use App\Core\Access\Enums\RoleLevel;
use App\Core\BI\Entities\Dashboard;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use Illuminate\View\Component;

class DashboardSelector extends Component
{
    public function __construct(protected string $current)
    {
    }

    public function render()
    {
        $user = UserService::user();
        $current = $this->current;
        $userIsManager = has_min_access(RoleLevel::Manager, 'dashboard', $user);
        $dashboards = Dashboard::query()
            ->userHaveAccess($user)
            ->where('is_active', '=', true)
            ->orderBy('order')
            ->get();

        return WebResponse::view(
            'modules.dashboard.components.selector',
            compact('dashboards', 'current', 'userIsManager')
        );
    }
}

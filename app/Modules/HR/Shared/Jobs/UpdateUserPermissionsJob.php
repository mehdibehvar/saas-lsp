<?php

namespace App\Modules\HR\Shared\Jobs;

use App\Core\Access\Entities\Role;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Request;

class UpdateUserPermissionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private EmployeeService $employeeService;
    private User $user;

    public function __construct(private readonly int $userId, private readonly array $rolesIds)
    {
        $this->user = UserService::find($this->userId);
        $this->employeeService = new EmployeeService($this->user, EmployeeDTO::fromRequest(Request::capture()));
    }

    public function handle()
    {
        $this->employeeService->assignUserPermissions($this->rolesIds);
    }
}

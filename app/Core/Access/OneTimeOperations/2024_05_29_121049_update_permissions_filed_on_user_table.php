<?php

use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asyncronously.
     */
    protected bool $async = false;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        \App\Core\User\Entities\User::query()->with('employee.position')
            ->where('permissions', 'like', "%crm:%")
            ->chunkById(100, function ($users) {
            foreach ($users as $user) {
                if($user?->employee?->position?->roles) {
                    (new \App\Modules\HR\Shared\Services\EmployeeService($user, new EmployeeDTO))
                        ->assignPermissions($user?->employee?->position?->roles);
                    echo '-';
                }
            }
        });
    }
};

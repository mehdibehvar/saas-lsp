<?php

namespace App\Modules\HR\Shared\Jobs;

use App\Core\User\Entities\User;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateEmployeeForUserJob /*implements ShouldQueue*/
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly User $user,
        private readonly Position $position,
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $dto = (new EmployeeDTO())
            ->setMobile($this->user->mobile)
            ->setFullName($this->user->full_name ?? $this->user->username ?? $this->user->email ?? 'بی نام')
            ->setStatus(EmployeeStatus::Hired->value)
            ->setContractType(EmployeeContractType::FullTime->value)
            ->setPositionId($this->position->id);

        $employeeService = new EmployeeService($this->user);
        $employeeService->save($dto);
    }
}

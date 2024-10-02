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

namespace App\Core\User\Jobs;

use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Services\EmployeeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;

class CompleteImportUsers implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly array $user,
        private readonly Position $userPosition
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->isUserExist($this->user)) {
            $user           = User::query()->firstOrCreate($this->user);
            $user->code     = $user->generateCode();
            $user->password = empty($user->national_code) ? null : Hash::make($user->national_code);
            $user->save();

            event(new UserRegistered($user));

            $this->addPositionToUser($user, $this->userPosition->id);
        }
    }

    private function addPositionToUser(User $user, string $positionId): void
    {
        Employee::create([
            'user_id'       => $user->id,
            'full_name'     => $user->real_name,
            'salary'        => 0,
            'contract_type' => 'full_time',
            'status'        => 'hired',
            'position_id'   => $positionId,
        ]);

        (new EmployeeService($user))->assignPermissions($positionId);
    }

    private function isUserExist(array $userData): bool
    {
        $query = User::query();

        if (!empty($userData['mobile'])) {
            $query->orWhere('mobile', $userData['mobile']);
        }
        if (!empty($userData['email'])) {
            $query->orWhere('email', $userData['email']);
        }
        if (!empty($userData['username'])) {
            $query->orWhere('username', $userData['username']);
        }
        if (!empty($userData['national_code'])) {
            $query->orWhere('national_code', $userData['national_code']);
        }

        return null !== $query->first();
    }
}

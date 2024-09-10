<?php

namespace App\Core\User\Observers;

use App\Core\User\Entities\UserLastActivityLog;
use App\Core\User\Repositories\UserRepository;

class UserLastActivityLogObserver
{
    public function __construct(private UserRepository $repository)
    {
    }

    public function created(UserLastActivityLog $log): void
    {
        $this->repository->update([
            'app_last_device' => $log['user_agent'],
            'app_last_use_date' => now(),
            'app_install_date' => $log->user->app_install_date ?? now(),
        ], $log->user_id);
    }
}

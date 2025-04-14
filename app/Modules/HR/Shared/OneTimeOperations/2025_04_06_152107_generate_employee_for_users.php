<?php

use App\Contracts\BaseOneTimeOperation;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Jobs\CreateEmployeeForUserJob;

return new class extends BaseOneTimeOperation
{
    protected bool $async = true;
    protected ?string $tag = null;

    public function process(): void
    {
        $position = Position::query()
            ->where('name_en', 'user')
            ->first();

        User::query()
            ->whereDoesntHave('employee')
            ->orderBy('id')
            ->chunkById(1000, function ($users) use ($position) {
                foreach ($users as $user) {
                    CreateEmployeeForUserJob::dispatch($user, $position);
                    echo '-';
                }
            });
    }
};

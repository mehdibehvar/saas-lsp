<?php

namespace App\Core\User\Observers;

use App\Core\User\Entities\User;
use App\Core\User\Services\UserSlugService;
use App\Core\User\Utilities\HashUtilities;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Jobs\CreateEmployeeForUserJob;
use Illuminate\Support\Facades\Hash;

class UserObserver
{
    public function creating(User $user): void
    {
        $user->code = $user->code ?? $user->generateCode();

        if (is_null($user->slug)) {
            $userSlugService = app(UserSlugService::class);
            $user->slug      = $userSlugService->make($user);
        }
    }

    public function created(User $user): void
    {
        if (! $user->employee) {
            $position = Position::query()->where('name_en', 'user')->first();
            if ($position) {
                CreateEmployeeForUserJob::dispatch($user, $position);
            }
        }
    }

    public function saving(User $user): void
    {
        if (
            $user->isDirty('password')
            && null !== $user->password
            && ! HashUtilities::isBcryptHash($user->password)
        ) {
            $user->password = Hash::make($user->password);
        }
    }
}

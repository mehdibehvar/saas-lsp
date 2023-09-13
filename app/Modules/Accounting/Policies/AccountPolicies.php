<?php

namespace App\Modules\Accounting\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingAccount;
use Illuminate\Database\Eloquent\Model;

class AccountPolicies extends Policy
{
    protected string $module = 'accounting';

    protected function isOwner(User $user, Model $entity): bool
    {
        /* @var AccountingAccount $entity*/
        return $user->id == $entity->created_by;
    }

    // TODO: implement export policy.
    public function export(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    // TODO: implement import policy.
    public function import(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    // TODO: implement ordering policy.
    public function ordering(User $user)
    {
        return AccessResponse::allow();
    }
}

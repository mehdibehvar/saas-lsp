<?php

namespace App\Modules\Accounting\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingAccount;

// TODO: develop AccountingCodingNodePolicies.
class AccountPolicies
{
    public function viewAny(User $user): AccessResponse
    {
        // return AccessResponse::deny('message');
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, AccountingAccount $accountingCodingNode): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, AccountingAccount $accountingCodingNode): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function export(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function import(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function ordering(User $user)
    {
        return AccessResponse::allow();
    }
}

<?php

namespace App\Modules\Accounting\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingRecord;

// TODO: develop AccountingCodingPolicies.
class AccountingRecordPolicies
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

    public function update(User $user, AccountingRecord $accountingCoding): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, AccountingRecord $accountingCoding): AccessResponse
    {
        return AccessResponse::allow();
    }
}

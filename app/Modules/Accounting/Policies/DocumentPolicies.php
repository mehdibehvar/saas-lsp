<?php

namespace App\Modules\Accounting\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingDocument;

// TODO: develop AccountingCodingPolicies.
class DocumentPolicies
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

    public function update(User $user, AccountingDocument $accountingDocument): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, AccountingDocument $accountingDocument): AccessResponse
    {
        return AccessResponse::allow();
    }
}

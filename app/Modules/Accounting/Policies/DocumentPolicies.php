<?php

namespace App\Modules\Accounting\Policies;

use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingCoding;
use App\Modules\Accounting\Entities\AccountingDocument;
use Illuminate\Database\Eloquent\Model;

class DocumentPolicies extends Policy
{
    protected string $module = 'accounting';

    protected function isOwner(User $user, Model $entity): bool
    {
        /* @var AccountingDocument $entity */
        return $user->id == $entity->created_by;
    }
}

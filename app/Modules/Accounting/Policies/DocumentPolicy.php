<?php

namespace App\Modules\Accounting\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Contracts\BaseModelContract;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\SalesFlow\Payment\Entities\Payment;

class DocumentPolicy extends Policy
{
    protected string $module = 'accounting';

    protected function isOwner(User $user, BaseModelContract $entity): bool
    {
        /** @var AccountingDocument $entity */
        return $user->id == $entity->created_by;
    }

    public function manualRegistration(User $user, Payment $payment)
    {
        if ($payment->documents()->exists()) {
            return AccessResponse::deny('اسناد این پرداخت قبلا ثبت شده است.');
        }

        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }
}

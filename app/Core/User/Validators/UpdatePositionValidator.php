<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\HR\Shared\Entities\Employee;

class UpdatePositionValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'position_id' => 'required|exists:hr_positions,id',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!Employee::where('user_id', $this->requestData['user_id'])->count()) {
            $this->setError('کابران عضو کارمندان سازمان نمیباشد');

            return true;
        }

        return false;
    }
}

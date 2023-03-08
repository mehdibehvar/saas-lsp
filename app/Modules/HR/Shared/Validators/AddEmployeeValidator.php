<?php

namespace App\Modules\HR\Shared\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\HR\Shared\DTOs\EmployeeContractType;

class AddEmployeeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'full_name' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'mobile' => 'required|mobile',
            'gender' => 'required|in:male,female',
            'address' => 'required|string',
            'team' => 'required|exists:hr_teams,id',
            'career_position' => 'required|exists:hr_positions,id',
            'salary' => 'required|numeric',
            'contract_type' => 'required|array',
            'supervisor_employee_id' => 'nullable|exists:hr_employees,id',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!EmployeeContractType::tryFrom($this->requestData['contract_type'][0])) {
            $this->setError('نوع قرار داد نادرست است');

            return true;
        }

        return false;
    }
}

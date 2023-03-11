<?php

namespace App\Modules\HR\Shared\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\HR\Shared\DTOs\EmployeeContractType;

class AddEmployeeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'employee_id' => 'nullable|exists:hr_employees,id',
            'full_name' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'mobile' => 'required|mobile',
            'gender' => 'required|array',
            'address' => 'required|string',
            'team' => 'nullable|exists:hr_teams,id',
            'position_id' => 'required|exists:hr_positions,id',
            'salary' => 'required|numeric',
            'contract_type' => 'required|array',
            'supervisor_employee_id' => 'nullable|exists:hr_employees,id',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!EmployeeContractType::tryFrom($this->requestData['contract_type'][0])) {
            $this->setError('نوع قرار داد نادرست است');

            return true;
        }

        if(!in_array($this->requestData['gender'][0], ['male', 'female'])){
            $this->setError('جنسیب انتخاب شده نادرست است');

            return true;
        }

        return false;
    }
}

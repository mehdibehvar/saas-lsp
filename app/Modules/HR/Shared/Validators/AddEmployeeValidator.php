<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\HR\Shared\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;

class AddEmployeeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id'           => 'required|exists:users,id',
            'full_name'         => 'required|string',
            'mobile'            => 'nullable|mobile',
            'gender'            => 'nullable',
            'salary'            => 'nullable|numeric',
            'contract_type'     => 'nullable',
            'position_id'       => 'required|exists:hr_positions,id',
            'employee_id'       => 'nullable|exists:hr_employees,id',
            'address'           => 'nullable|string',
            'team'              => 'nullable|exists:hr_teams,id',
            'supervisor'        => 'nullable|exists:hr_employees,id',
            'starts_at'         => 'nullable|date',
            'ends_at'           => 'nullable|date',
            'status'            => 'nullable|string',
            'other_positions'   => 'nullable|array',
            'other_positions.*' => 'exists:hr_positions,id',
            'unique_id' => 'nullable|string|size:32',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required'     => 'کاربری انتخاب نشده است',
            'full_name.required'   => 'نام نمایشی وارد نشده است',
            'position_id.required' => 'پوزیشن شغلی انتخاب نشده است',
        ];
    }

    public function hasCustomError(): bool
    {
        if (isset($this->requestData['contract_type'])
            && !EmployeeContractType::tryFrom($this->requestData['contract_type'])
        ) {
            $this->setError('نوع قرار داد نادرست است');

            return true;
        }

        if (isset($this->requestData['status']) && !EmployeeStatus::tryFrom($this->requestData['status'])) {
            $this->setError('وضعیت نادرست است');

            return true;
        }

        if (isset($this->requestData['gender'])
            && !\in_array($this->requestData['gender'], ['male', 'female'], true)
        ) {
            $this->setError('جنسیب انتخاب شده نادرست است');

            return true;
        }

        return false;
    }
}

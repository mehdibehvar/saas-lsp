<?php

declare(strict_types=1);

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

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies\Validations;

class ExportExcelValidation implements ValidationInterface
{
    public function rules(): array
    {
        return [
            'column' => ['required', 'array'],
            'column.*' => ['required', 'string', 'in:mobile,email,full_name,followup_count,last_followup_date,owner_name,state_name,entity_name'],
        ];
    }

    public function messages(): array
    {
        return [];
    }

    public function attributes(): array
    {
        return [
            'column' => 'فیلدهای خروجی',
            'column.*' => 'فیلدهای خروجی',
        ];
    }
}

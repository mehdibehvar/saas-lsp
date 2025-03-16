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

use App\Core\BPMS\Entities\WorkflowState;

class ChangeStateTaskValidation extends AbstractValidation
{
    public function rules(): array
    {
        $workflowStateTable = (new WorkflowState())->getTable();

        $rules = [
            'new_state_id' => ['required', 'numeric', "exists:{$workflowStateTable},id"],
        ];

        if($this->isStore) {
            $rules['sure'] = ['required', 'in:true'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'sure' => 'برای انجام این کار لازم است گزینه اطمینان از انجام کار را انتخاب کنید.',
        ];
    }

    public function attributes(): array
    {
        return [
            'new_state_id' => 'مرحله جدید',
        ];
    }
}

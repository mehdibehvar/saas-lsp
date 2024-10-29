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

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies\Validations;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;

class ChangeOwnerTaskValidation implements ValidationInterface
{
    public function data(Request $request): array
    {
        $entities_type = [];
        $entities_id   = [];
        foreach ($request->get('entity', []) as $entity) {
            [$entities_type[], $entities_id[]] = explode(',', $entity);
        }
        $request->merge(compact('entities_type', 'entities_id'));

        return $request->all();
    }

    public function rules(): array
    {
        $workflowTable      = (new Workflow())->getTable();
        $workflowStateTable = (new WorkflowState())->getTable();
        $lmsProductTable    = (new Product())->getTable();
        $userTable          = (new User())->getTable();

        return [
            'workflow_id'         => ['required', "exists:{$workflowTable},id"],
            'states_id'           => ['required', 'array'],
            'states_id.*'         => ['required', "exists:{$workflowStateTable},id"],
            'entities_type'       => ['nullable', 'array'],
            'entities_type.*'     => ['required', 'string', "in:{$lmsProductTable}"],
            'entities_id'         => ['nullable', 'array'],
            'entities_id.*'       => ['required', 'string', "exists:{$lmsProductTable},id"],
            'owners_id'           => ['nullable', 'array'],
            'owners_id.*'         => ['required', 'string', "exists:{$userTable},id"],
            'new_owners_id'       => ['required', 'array'],
            'new_owners_id.*'     => ['required', 'string', "exists:{$userTable},id"],
            'followup_start_date' => ['nullable', 'date_format:Y-m-d'],
            'followup_end_date'   => ['nullable', 'date_format:Y-m-d'],
            'sure'                => ['required', 'in:true'],
        ];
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
            'workflow_id'         => 'فرآیند',
            'states_id'           => 'مرحله',
            'states_id.*'         => 'مرحله',
            'entity'              => 'فیلتر محصول',
            'entities_type'       => 'فیلتر محصول',
            'entities_type.*'     => 'فیلتر محصول',
            'entities_id'         => 'فیلتر محصول',
            'entities_id.*'       => 'فیلتر محصول',
            'owners_id'           => 'مسئول تسک',
            'owners_id.*'         => 'مسئول تسک',
            'new_owners_id'       => 'پیگیری کننده جدید',
            'new_owners_id.*'     => 'پیگیری کننده جدید',
            'followup_start_date' => 'ابندای بازه آخرین پیگری',
            'followup_end_date'   => 'انتهای بازه آخرین پیگری',
        ];
    }
}

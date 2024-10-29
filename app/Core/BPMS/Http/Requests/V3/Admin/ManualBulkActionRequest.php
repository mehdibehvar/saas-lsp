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

namespace App\Core\BPMS\Http\Requests\V3\Admin;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\User\Entities\User;
use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Entities\Product;

class ManualBulkActionRequest extends BaseRequest
{
    public function rules()
    {
        $workflowTable      = (new Workflow())->getTable();
        $workflowStateTable = (new WorkflowState())->getTable();
        $lmsProductTable    = (new Product())->getTable();
        $userTable          = (new User())->getTable();

        return [
            'workflow_id'         => ['required', "exists:{$workflowTable},id"],
            'states_id'           => ['required', 'array'],
            'states_id.*'         => ['required', "exists:{$workflowStateTable},id"],
            'column'              => ['required', 'array'],
            'column.*'            => ['required', 'string', 'in:mobile,email,full_name,followup_count,last_followup_date,owner_name,state_name,entity_name'],
            'entities_type'       => ['nullable', 'array'],
            'entities_type.*'     => ['required', 'string', "in:{$lmsProductTable}"],
            'entities_id'         => ['nullable', 'array'],
            'entities_id.*'       => ['required', 'string', "exists:{$lmsProductTable},id"],
            'owners_id'           => ['nullable', 'array'],
            'owners_id.*'         => ['required', 'string', "exists:{$userTable},id"],
            'followup_start_date' => ['nullable', 'date_format:Y-m-d'],
            'followup_end_date'   => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    public function attributes()
    {
        return [
            'workflow_id'         => 'فرآیند',
            'states_id'           => 'مرحله',
            'states_id.*'         => 'مرحله',
            'column'              => 'فیلدهای خروجی',
            'column.*'            => 'فیلدهای خروجی',
            'entity'              => 'فیلتر محصول',
            'entities_type'       => 'فیلتر محصول',
            'entities_type.*'     => 'فیلتر محصول',
            'entities_id'         => 'فیلتر محصول',
            'entities_id.*'       => 'فیلتر محصول',
            'owners_id'           => 'کارشناس فروش',
            'owners_id.*'         => 'کارشناس فروش',
            'followup_start_date' => 'ابندای بازه آخرین پیگری',
            'followup_end_date'   => 'انتهای بازه آخرین پیگری',
        ];
    }

    protected function prepareForValidation(): void
    {
        $entities_type = [];
        $entities_id   = [];
        foreach ($this->get('entity', []) as $entity) {
            [$entities_type[], $entities_id[]] = explode(',', $entity);
        }
        $this->merge(compact('entities_type', 'entities_id'));
    }
}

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

namespace App\Core\BPMS\Http\Requests;

use App\Core\BPMS\Services\TaskDispatcher\Dispatchers;
use App\Core\User\Entities\User;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rules\RequiredIf;

class WorkflowRequest extends BaseRequest
{
    public function rules(): array
    {
        $userTable = (new User())->getTable();

        return [
            'distribution_plan'                  => 'required|array',
            'distribution_plan.algorithm_1'      => 'required|in:' . implode(',', array_column(Dispatchers::cases(), 'value')),
            'distribution_plan.algorithm_2'      => 'nullable|in:' . implode(',', array_column(Dispatchers::cases(), 'value')),
            'distribution_manager'               => "nullable|numeric|exists:{$userTable},id",
            'distribution_plan.owner_candidates' => [
                'nullable',
                'array',
                new RequiredIf(fn () => $this->get('distribution_plan')['algorithm_1'] !== Dispatchers::Manual->value),
            ],
            'distribution_plan.owner_candidates.*'      => "numeric|exists:{$userTable},id",
            'distribution_plan.redistribution_per_hour' => 'required|numeric|min:0',
            'distribution_plan.propagation_delay'       => 'required|numeric|min:0',
            'distribution_plan.hours'                   => 'nullable|array',
            'distribution_plan.hours.*.status'          => 'nullable|in:on,1',
            'distribution_plan.hours.*.start'           => 'nullable|numeric|min:0|max:23',
            'distribution_plan.hours.*.end'             => 'nullable|numeric|min:0|max:23',
        ];
    }

    public function messages(): array
    {
        return [
            'distribution_plan.required' => 'برنامه توزیع را تنظیم کنید',
            'distribution_plan.algorithm_1.required' => 'الگوریتم اول توزیع را مشخص کنید',
            'distribution_plan.distribution_manager.exists' => 'مسئول توزیع اشتباه انتخاب شده است',
            'distribution_plan.owner_candidates.required' => 'دریافت کنندگان مجاز را مشخص کنید',
            'distribution_plan.redistribution_per_hour.required' => 'مقدار ارجاع به دیگری در صورت به تاخیر افتاده تسک را مشخص کنید',
            'distribution_plan.propagation_delay.required' => 'مقدار تاخیر در توزیع تسک را مشخص کنید',
        ];
    }
}

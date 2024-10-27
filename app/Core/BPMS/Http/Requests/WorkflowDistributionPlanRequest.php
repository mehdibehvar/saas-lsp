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

use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use App\Core\Notify\Utilities\WorkflowDistributionPlan;
use App\Core\User\Entities\User;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rules\RequiredIf;

class WorkflowDistributionPlanRequest extends BaseRequest
{
    public function rules(): array
    {
        $userTable         = (new User())->getTable();
        $ownerSelectors    = implode(',', array_column(OwnerSelectorMap::cases(), 'value'));
        $datetimeSelectors = implode(',', array_column(DatetimeSelectorMap::cases(), 'value'));
        $plan              = $this->get('distribution_plan') ?? [];

        return [
            'distribution_plan'                   => 'required|array',
            'distribution_plan.owner_selector'    => 'required|string|in:' . $ownerSelectors,
            'distribution_plan.datetime_selector' => [
                'nullable',
                'string',
                'in:' . $datetimeSelectors,
                new RequiredIf(
                    static fn () => !WorkflowDistributionPlan::isManual($plan)
                ),
            ],
            'distribution_managers' => [
                'nullable',
                'array',
                new RequiredIf(
                    static fn () => WorkflowDistributionPlan::isManual($plan)
                ),
            ],
            'distribution_managers.*' => [
                'numeric',
                "exists:{$userTable},id",
            ],
            'owner_candidates' => [
                'nullable',
                'array',
                new RequiredIf(
                    static fn () => WorkflowDistributionPlan::isManual($plan)
                ),
            ],
            'owner_candidates.*'                        => "numeric|exists:{$userTable},id",
            'dedicated_owner_candidates'                => 'nullable|array',
            'dedicated_owner_candidates.*.entity'       => 'string',
            'dedicated_owner_candidates.*.owners'       => 'array',
            'dedicated_owner_candidates.*.owners.*'     => "numeric|exists:{$userTable},id",
            'authorized_importers'                      => 'nullable|array',
            'authorized_importers.*'                    => "numeric|exists:{$userTable},id",
            'distribution_plan.redistribution_per_hour' => 'required|numeric|min:0',
            'distribution_plan.propagation_delay'       => 'required|numeric|min:0',
            'distribution_plan.hours'                   => 'nullable|array',
            'distribution_plan.hours.*.status'          => 'nullable|in:on,1',
            'distribution_plan.hours.*.start'           => 'nullable|numeric|min:0|max:23',
            'distribution_plan.hours.*.end'             => 'nullable|numeric|min:0|max:23',
        ];
    }

    public function attributes(): array
    {
        return [
            'distribution_manager'       => 'مسئول توزیع',
            'authorized_importers'       => 'مسئول ایمپورت تسک',
            'dedicated_owner_candidates' => 'پیگیری کنندگان اختصاصی',
        ];
    }

    public function messages(): array
    {
        return trans('bpms::validation.distribution_plan_request');
    }
}

<?php

namespace App\Core\BPMS\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\View\Component;

class DistributionHours extends Component
{
    public function render()
    {
        $days = [
            [
                'fa' => 'شنبه',
                'en' => 'saturday',
                'start' => $distributionPlan['hours']['saturday']['start'] ?? 9,
                'end' => $distributionPlan['hours']['saturday']['start'] ?? 17,
                'status' => ! isset($distributionPlan['hours']['saturday']['status']) || $distributionPlan['hours']['saturday']['status'] == 1 ? 1 : 0,
            ],
            [
                'fa' => 'یکشنبه',
                'en' => 'sunday',
                'start' => $distributionPlan['hours']['sunday']['start'] ?? 9,
                'end' => $distributionPlan['hours']['sunday']['start'] ?? 17,
                'status' => ! isset($distributionPlan['hours']['sunday']['status']) || $distributionPlan['hours']['sunday']['status'] == 1 ? 1 : 0,
            ],
            [
                'fa' => 'دوشنبه',
                'en' => 'monday',
                'start' => $distributionPlan['hours']['monday']['start'] ?? 9,
                'end' => $distributionPlan['hours']['monday']['start'] ?? 17,
                'status' => ! isset($distributionPlan['hours']['monday']['status']) || $distributionPlan['hours']['monday']['status'] == 1 ? 1 : 0,
            ],
            [
                'fa' => 'سه شنبه',
                'en' => 'tuesday',
                'start' => $distributionPlan['hours']['tuesday']['start'] ?? 9,
                'end' => $distributionPlan['hours']['tuesday']['start'] ?? 17,
                'status' => ! isset($distributionPlan['hours']['tuesday']['status']) || $distributionPlan['hours']['tuesday']['status'] == 1 ? 1 : 0,
            ],
            [
                'fa' => 'چهارشنبه',
                'en' => 'wednesday',
                'start' => $distributionPlan['hours']['wednesday']['start'] ?? 9,
                'end' => $distributionPlan['hours']['wednesday']['start'] ?? 17,
                'status' => ! isset($distributionPlan['hours']['wednesday']['status']) || $distributionPlan['hours']['wednesday']['status'] == 1 ? 1 : 0,
            ],
            [
                'fa' => 'پنج شنبه',
                'en' => 'thursday',
                'start' => $distributionPlan['hours']['thursday']['start'] ?? 9,
                'end' => $distributionPlan['hours']['thursday']['start'] ?? 14,
                'status' => ! isset($distributionPlan['hours']['thursday']['status']) || $distributionPlan['hours']['thursday']['status'] == 1 ? 1 : 0,
            ],
            [
                'fa' => 'جمعه',
                'en' => 'friday',
                'start' => $distributionPlan['hours']['friday']['start'] ?? '',
                'end' => $distributionPlan['hours']['friday']['start'] ?? '',
                'status' => isset($distributionPlan['hours']['friday']['status']) && $distributionPlan['hours']['friday']['status'] == 1 ? 1 : 0,
            ],
        ];

        return WebResponse::view(
            'modules.bpms.workflow.partials.distribution-plan.hours',
            compact('days')
        );
    }
}

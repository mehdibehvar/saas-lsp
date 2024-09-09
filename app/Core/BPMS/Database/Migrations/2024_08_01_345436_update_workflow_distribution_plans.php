<?php

namespace BPM\Database\Migrations;

use App\Core\BPMS\Services\DistributionTask\DatetimeSelector\DatetimeSelectorMap;
use App\Core\BPMS\Services\DistributionTask\OwnerSelector\OwnerSelectorMap;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    public function up()
    {
        $workflows = DB::table('bpms_workflows')
            ->whereNotNull('distribution_plan')
            ->get();

        foreach ($workflows as $workflow) {
            $plan = json_decode($workflow->distribution_plan, true);
            if (empty($plan)) {
                continue;
            }

            if (isset($plan['algorithm_1'])) {
                unset($plan['algorithm_1']);
                $plan['owner_selector'] = OwnerSelectorMap::default()->value;
            }

            if (isset($plan['algorithm_2'])) {
                unset($plan['algorithm_2']);
                $plan['datetime_selector'] = DatetimeSelectorMap::default()->value;
            }

            DB::table('bpms_workflows')
                ->where('id', '=', $workflow->id)
                ->update(['distribution_plan' => json_encode($plan, JSON_UNESCAPED_UNICODE)]);
        }
    }

    public function down()
    {
    }
};

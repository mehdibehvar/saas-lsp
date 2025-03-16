<?php

namespace App\Core\BPMS\Tests;

use App\Core\BPMS\Enums\ManualBulkAction;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;

trait BulkActionProvider
{
    public function getDataAction(
        int $stateCount,
        int $taskCount,
        ManualBulkAction $action,
        array $extraData = [],
    ): array {
        $owner = User::factory()->create();
        $product = Product::factory()->create();
        $nextFollowupDate = now()->addHours(5);
        $workflow = $this->provideWorkflow(
            stateCount: $stateCount,
            taskCount : $taskCount,
            taskData  : [
                            'owner_id' => $owner->id,
                            'entity_type' => $product->getMorphClass(),
                            'entity_id' => $product->id,
                            'next_followup_date' => $nextFollowupDate,
                        ],
        );
        $data = [
            'action' => $action->name,
            'workflow_id' => $workflow->id,
            'states_id' => $workflow->states->pluck('id')->toArray(),
            'entities_type' => [$product->getMorphClass()],
            'entities_id' => [$product->id],
            'owners_id' => [$owner->id],
            'followup_start_date' => $nextFollowupDate->subDay()->format('Y-m-d'),
            'followup_end_date' => $nextFollowupDate->addDays(2)->format('Y-m-d'),
            'sure' => 'true',
        ];

        return [$workflow, array_merge($data, $extraData)];
    }
}

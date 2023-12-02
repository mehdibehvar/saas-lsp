<?php

namespace App\Core\BPMS\Services\FollowupManager;

use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read FollowupManager $resource
 */
class FollowupManagerTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'taskNotices' => $this->resource->taskNotices(),
            'taskFollowups' => $this->resource->taskFollowups(),
            'taskCoupons' => $this->resource->taskCoupons(),
            'lastFollowupTask' => $this->resource->lastFollowupTask(),
            'allUserFollowups' => $this->resource->allUserFollowups(),
            'enrollments' => $this->resource->enrollments(),
        ];
    }
}

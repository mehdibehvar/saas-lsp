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

namespace App\Core\BPMS\Services\FollowupManager;

use App\Core\BPMS\Http\Transformers\FollowupTransformer;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property FollowupManager $resource
 */
class FollowupManagerTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'taskNotices'      => $this->resource->taskNotices(),
            'taskFollowups'    => $this->resource->taskFollowups(),
            'lastFollowupTask' => FollowupTransformer::make($this->request, $this->resource->lastFollowupTask()),
            'allUserFollowups' => $this->resource->allUserFollowups(),
            'taskCoupons'      => $this->resource->taskCoupons(),
            'enrollments'      => $this->resource->enrollments(),
        ];
    }
}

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

namespace App\Core\BPMS\Criteria;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class WorkflowExportedTaskCriteria implements CriteriaInterface
{
    public function __construct(private array $filters)
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $query = $model
            ->select($this->filters['column'])
            ->where('workflow_id', $this->filters['workflow_id'])
            ->whereIn('current_state_position', $this->filters['state']);

        if (! empty($this->filters['entities_type'])) {
            $query->whereIn('entity_type', $this->filters['entities_type'])
                ->whereIn('entity_id', $this->filters['entities_id']);
        }
        if (! empty($this->filters['followup_start_date'])) {
            $query->where('last_followup_date', '>=', $this->filters['followup_start_date']);
        }
        if (! empty($this->filters['followup_end_date'])) {
            $query->where('last_followup_date', '<', $this->filters['followup_end_date']);
        }

        return $query;
    }
}

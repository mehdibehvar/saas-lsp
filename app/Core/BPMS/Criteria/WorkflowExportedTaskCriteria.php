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

use App\Core\BPMS\DTOs\WorkflowExportDTO;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class WorkflowExportedTaskCriteria implements CriteriaInterface
{
    public function __construct(private WorkflowExportDTO $dto)
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $query = $model
            ->select($this->dto->column)
            ->where('workflow_id', $this->dto->workflowId)
            ->whereIn('current_state_position', $this->dto->state);

        if (! empty($this->dto->entitiesType)) {
            foreach ($this->dto->entitiesType as $index => $entityType) {
                $query->where(fn ($query) => $query->where('entity_type', $entityType)
                    ->where('entity_id', $this->dto->entitiesId[$index]));
            }
        }
        if (! empty($this->dto->ownersId)) {
            $query->whereIn('owner_id', $this->dto->ownersId);
        }
        if (! empty($this->dto->followupStartDate)) {
            $query->where('last_followup_date', '>=', $this->dto->followupStartDate);
        }
        if (! empty($this->dto->followupEndDate)) {
            $query->where('last_followup_date', '<', $this->dto->followupEndDate);
        }

        return $query;
    }
}

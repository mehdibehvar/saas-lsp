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

use App\Core\BPMS\DTOs\ManualBulkActionDTO;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class ManualBulkActionTaskCriteria implements CriteriaInterface
{
    public function __construct(private ManualBulkActionDTO $dto)
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $columns = array_diff($this->dto->column, ['state_name', 'entity_name', 'owner_name']);
        $columns[] = 'id';

        $with = [];
        if (in_array('state_name', $this->dto->column)) {
            $with[] = 'state:id,name_fa';
            $columns[] = 'state_id';
        }
        if (in_array('entity_name', $this->dto->column)) {
            $with[] = 'entity:id,title';
            $columns[] = 'entity_type';
            $columns[] = 'entity_id';
        }
        if (in_array('owner_name', $this->dto->column)) {
            $with[] = 'owner:id,real_name,display_name';
            $columns[] = 'owner_id';
        }

        $query = $model
            ->with($with)
            ->where('workflow_id', $this->dto->workflowId)
            ->whereIn('state_id', $this->dto->statesId);

        if (! empty($columns)) {
            $query->select($columns);
        }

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

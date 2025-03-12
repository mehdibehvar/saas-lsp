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
use Illuminate\Support\Carbon;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class ManualBulkActionTaskCriteria implements CriteriaInterface
{
    public function __construct(private ManualBulkActionDTO $dto)
    {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        $query = $this->initializeQuery($model);

        $this->applyEntityFilters($query);
        $this->applyOwnerFilters($query);
        $this->applyFollowupDateFilters($query);
        $this->applyOwnerIdNotNullFilters($query);

        return $query;
    }

    private function initializeQuery($model)
    {
        [$columns, $with] = $this->getColumnsAndRelations();

        return $model
            ->select($columns)
            ->with($with)
            ->where('workflow_id', $this->dto->workflowId)
            ->whereIn('state_id', $this->dto->statesId);
    }

    private function applyEntityFilters($query): void
    {
        if (empty($this->dto->entitiesType)) {
            return;
        }

        $query->where(function ($query) {
            foreach ($this->dto->entitiesType as $index => $entityType) {
                $query->orWhere(fn($query) => $query
                    ->where('entity_type', $entityType)
                    ->where('entity_id', $this->dto->entitiesId[$index])
                );
            }
        });
    }

    private function applyOwnerFilters($query): void
    {
        if (! empty($this->dto->ownersId)) {
            $query->whereIn('owner_id', $this->dto->ownersId);
        }
    }

    private function applyFollowupDateFilters($query): void
    {
        if (! empty($this->dto->followupStartDate)) {
            $query->where(
                'next_followup_date',
                '>=',
                Carbon::parse($this->dto->followupStartDate)->endOfDay()
            );
        }
        if (! empty($this->dto->followupEndDate)) {
            $query->where(
                'next_followup_date',
                '<',
                Carbon::parse($this->dto->followupEndDate)->endOfDay()
            );
        }
    }

    private function applyOwnerIdNotNullFilters($query): void
    {
        if ($this->dto->ownerIdNotNull) {
            $query->where('owner_id', '!=', null);
        }
    }

    public function getColumnsAndRelations(): array
    {
        $columns = $this->getBaseColumns();
        $with = $this->getRelations();

        return [$columns, $with];
    }

    private function getBaseColumns(): array
    {
        $columns = array_diff($this->dto->column, ['state_name', 'entity_name', 'owner_name']);
        $columns[] = 'id';

        if (in_array('state_name', $this->dto->column)) {
            $columns[] = 'state_id';
        }
        if (in_array('entity_name', $this->dto->column)) {
            $columns[] = 'entity_type';
            $columns[] = 'entity_id';
        }
        if (in_array('owner_name', $this->dto->column)) {
            $columns[] = 'owner_id';
        }

        return $columns;
    }

    private function getRelations(): array
    {
        $relations = [];

        if (in_array('state_name', $this->dto->column)) {
            $relations[] = 'state:id,name_fa';
        }
        if (in_array('entity_name', $this->dto->column)) {
            $relations[] = 'entity:id,title';
        }
        if (in_array('owner_name', $this->dto->column)) {
            $relations[] = 'owner:id,real_name,display_name';
        }

        return $relations;
    }
}


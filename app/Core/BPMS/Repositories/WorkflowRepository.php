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

namespace App\Core\BPMS\Repositories;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

class WorkflowRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id'                         => '=',
        'created_by'                 => '=',
        'type'                       => 'in',
        'name_en'                    => 'like',
        'name_fa'                    => 'like',
        'is_default'                 => 'like',
        'prevent_duplicates'         => 'like',
        'merge_finals_in_one_column' => 'like',
    ];

    public function model()
    {
        return Workflow::class;
    }

    public function allWorkflowManagerIds(): array
    {
        return $this
            ->select(['workflow_manager'])
            ->distinct()
            ->pluck('workflow_manager')
            ->toArray()
        ;
    }

    public function relatedWorkflows(
        WorkflowType $type,
        CRMSearchParams $params,
    ) {
        return $this->model()::query()
            ->withCount(
                [
                    'tasks' => static fn ($query) => resolve(SearchService::class)->execute($query, $params)
                        ->whereHas('state', function (Builder $query) {
                            $query->whereIn('position', [StatePosition::Start, StatePosition::Middle]);
                        }),
                ]
            )
            ->where('type', '=', $type)
            ->get(['name_fa', 'id'])
        ;
    }
}

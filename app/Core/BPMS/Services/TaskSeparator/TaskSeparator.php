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

namespace App\Core\BPMS\Services\TaskSeparator;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Services\TaskSearch\CRMSearchParams;
use App\Core\BPMS\Services\TaskSearch\SearchService;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\JoinClause;

class TaskSeparator
{
    private Collection $separatedTasks;

    public function __construct(
        private readonly SearchService $searchService
    ) {
        $this->separatedTasks = new Collection();
    }

    public function separate(
        Workflow $workflow,
        CRMSearchParams $params
    ): Collection {
        foreach ($workflow->states as $state) {
            if ($workflow->merge_finals_in_one_column && $state->position->isFinal()) {
                continue;
            }

            $this->handleColumn($params, $workflow, $state);
        }

        if ($workflow->merge_finals_in_one_column) {
            $this->handleMergedColumns($params, $workflow);
        }

        return $this->separatedTasks;
    }

    private function finalStates(Workflow $workflow): Collection
    {
        return $workflow->states
            ->filter(static function ($item) {
                return $item->position->isFinal();
            })
        ;
    }

    private function finalStatesId(Workflow $workflow): array
    {
        return $this->finalStates($workflow)
            ->pluck('id')
            ->toArray()
        ;
    }

    private function mergedFinalStatesId(Workflow $workflow): string
    {
        return implode('-', $this->finalStatesId($workflow));
    }

    private function mergedFinalStatesTitle(Workflow $workflow): string
    {
        return implode(
            ' / ',
            $this->finalStates($workflow)
                ->pluck('name_fa')
                ->toArray()
        );
    }

    private function buildBaseQuery(
        CRMSearchParams $params,
        Workflow $workflow,
        array $stateIds,
    ): Builder {
        return $this->searchService->execute(Task::query(), $params)
            ->where('workflow_id', '=', $workflow->id)
            ->has('workflow')
            ->whereIn('state_id', $stateIds)
        ;
    }

    private function loadRelations(Builder $baseQuery): Builder
    {
        return $baseQuery
            ->withCount(
                [
                    'followups' => fn($query) => $query->where('type', '=', FollowupType::Followup),
                    'followups as requests_count' => fn($query) => $query->where('type', '=', FollowupType::Request),
                ]
            )
            ->with(
                [
                    'user',
                    'user.media',
                    'owner',
                    'owner.media',
                    'entity',
                    'entity.media',
                    'state',
                    'source',
                ]
            )
        ;
    }

    private function getRoute(Workflow $workflow, array $stateIds, bool $isFinal): string
    {
        return safe_route(
            'api.workflow.loadMoreTask',
            array_merge(
                request()->all(),
                [
                    'workflow' => $workflow->id,
                    'states'   => json_encode($stateIds),
                    'is_final' => $isFinal,
                ]
            )
        );
    }

    private function handleMergedColumns(
        CRMSearchParams $params,
        Workflow $workflow
    ): void {
        $baseQuery = $this->buildBaseQuery($params, $workflow, $this->finalStatesId($workflow));
        $totalProductPrice = $this->calculateTotalProductPrice(clone $baseQuery);
        $tasks     = $this->loadRelations($baseQuery)
            ->orderByDesc('priority')
            ->orderByDesc('last_followup_date')
            ->limit(config('workflow.screen.pagination.per_page'))
            ->get()
        ;

        $item = new SeparateItem(
            uniqueKey        : $this->mergedFinalStatesId($workflow),
            title            : $this->mergedFinalStatesTitle($workflow),
            tasks            : $tasks,
            totalCount       : $baseQuery->count(),
            totalProductPrice: $totalProductPrice,
            route            : $this->getRoute($workflow, $this->finalStatesId($workflow), true),
        );
        $item->isMerged = true;
        $item->isFinal  = true;

        $this->separatedTasks->push($item);
    }

    private function handleColumn(
        CRMSearchParams $params,
        Workflow $workflow,
        WorkflowState $state
    ): void {
        $baseQuery = $this->buildBaseQuery($params, $workflow, [$state->id]);
        $totalProductPrice = $this->calculateTotalProductPrice(clone $baseQuery);
        $tasks     = $this->loadRelations($baseQuery)
            ->orderByDesc('priority')
            ->orderBy(
                $state->position->isFinal() ? 'last_followup_date' : 'next_followup_date',
                $state->position->isFinal() ? 'desc' : 'asc'
            )
            ->limit(config('workflow.screen.pagination.per_page'))
            ->get()
        ;

        $item = new SeparateItem(
            uniqueKey        : (string) $state->id,
            title            : $state->name_fa,
            tasks            : $tasks,
            totalCount       : $baseQuery->count(),
            totalProductPrice: $totalProductPrice,
            route            : $this->getRoute($workflow, [$state->id], $state->position->isFinal()),
        );
        $item->isFinal = $state->position->isFinal();

        $this->separatedTasks->push($item);
    }

    private function calculateTotalProductPrice(Builder $baseQuery): int
    {
        $lmsProductTable = (new Product())->getTable();
        $taskTable = (new Task())->getTable();
        $baseQuery
            ->select(["{$lmsProductTable}.price as product_price"])
            ->join($lmsProductTable, function (JoinClause $query) use ($taskTable, $lmsProductTable) {
                $query->on("{$taskTable}.entity_id", '=', "{$lmsProductTable}.id")
                    ->where("{$taskTable}.entity_type", '=', (new Product())->getMorphClass())
                ;
            })
        ;

        return array_sum(
            $baseQuery->pluck('product_price')->toArray()
        );
    }
}

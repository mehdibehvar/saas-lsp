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

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetFilterable;
use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\General\Utilities\PriceFormatter;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class LmsSaleLeadCoursesWidget extends BaseWidget implements WidgetTabable, WidgetFilterable
{
    private Collection $result;
    private array $states = [];

    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'وضعیت لیدهای دوره‌ها')
            ->make('table', 'table', 'نمایش جدولی');
    }

    public function init(): void
    {
        $workflows = $this->getWorkflows();
        if ($workflows->count() > 1) {
            $this->result = $this->getTaskData('current_state_position');
            $states = collect(StatePosition::cases());
        } else {
            $workflowId = $workflows->first()->id;
            $states = $this->getWorkflowStates($workflowId);
            $this->result = $this->getTaskData('state_id');
        }

        $this->states = $this->transformState($states);
    }

    public function chart(): Chart
    {
        [$labels, $datasets] = $this->transformChartData();

        $chart = (new Chart())
            ->setLabels($labels)
            ->isStacked();

        foreach ($this->states as $case) {
            $dataset = $datasets[$case['key']] ?? [];
            if (empty(array_filter($dataset, fn ($item) => $item !== 0))) {
                continue;
            }
            $chart->setDataset(
                $case['name'],
                'column',
                $dataset,
                $case['color']
            );

        }

        return $chart;
    }

    public function table(): Table
    {
        $head = ['دوره', ...Arr::pluck($this->states, 'name'), 'درصد تبدیل', 'جمع ردیف'];

        $rawData = $this->collectRawData();
        $rows = $this->transformTableData($rawData);

        return (new Table())
            ->setHead($head)
            ->setBody($rows);
    }

    private function getWorkflows(): Collection
    {
        return Workflow::query()
            ->select('id')
            ->where('type', WorkflowType::Sale)
            ->get();
    }

    public function getTaskData(string $groupBy): Collection
    {
        $with = $groupBy === 'state_id' ? ['entity:id,title,price', 'state:id,name_fa,position'] : ['entity:id,title,price'];
        return Task::query()
            ->selectRaw("COUNT(id) as count, entity_type, entity_id, $groupBy as aggregate")
            ->with($with)
            ->whereHas('workflow', fn ($query) => $query
                ->where('type', WorkflowType::Sale)
            )
            ->where('entity_type', 'lms_products')
            ->where('finalized_at', '>=', $this->startDate)
            ->where('finalized_at', '<', $this->endDate)
            ->groupBy('entity_id', 'aggregate')
            ->having('count', '>', 10)
            ->orderBy('count')
            ->get();
    }

    private function getWorkflowStates(int $workflowId): Collection
    {
        return WorkflowState::query()
            ->where('workflow_id', $workflowId)
            ->get(['id', 'name_fa', 'position']);
    }

    private function transformState(Collection $states): array
    {
        function convertName($name): string
        {
            return match ($name) {
                StatePosition::Start => 'سرنخ',
                StatePosition::Middle => 'در حال پیگیری',
                StatePosition::FinalSuccess => 'موفق',
                StatePosition::FinalFailed => 'ناموفق',
                StatePosition::FinalClosed => 'بسته',
            };
        }

        $data = [];
        foreach ($states as $state) {
            $data[] = [
                'key' => $state instanceof StatePosition ? $state->value : $state['id'],
                'name' => $state instanceof StatePosition ? convertName($state) : $state['name_fa'],
                'color' => ColorEnum::convert($state instanceof StatePosition ? $state->colorClass() : $state['position']->colorClass()),
                'state' => $state instanceof StatePosition ? $state : $state['position']
            ];
        }

        return $data;
    }

    private function getAggregateByStatePosition(array $states, array $statePositions): array
    {
        $aggregate = [];
        foreach ($states as $state) {
            if (in_array($state['state'], $statePositions)) {
                $aggregate[] = $state['key'];
            }
        }
        return $aggregate;
    }

    private function getRateConvert(Collection $collection, array $successAggregate, array $finalAggregate): float
    {
        $success = $collection->whereIn('aggregate', $successAggregate)->sum('count');
        $final = $collection->whereIn('aggregate', $finalAggregate)->sum('count');

        return PercentageCalculation::part($success)->whole($final)->calculate(2);
    }

    private function collectRawData(): array
    {
        $finalAggregate = $this->getAggregateByStatePosition($this->states, [
            StatePosition::FinalClosed,
            StatePosition::FinalFailed,
            StatePosition::FinalSuccess,
        ]);
        $successAggregate = $this->getAggregateByStatePosition($this->states, [
            StatePosition::FinalSuccess,
        ]);

        $rows = [];
        foreach ($this->result->groupBy('entity_id') as $entityId => $data) {
            $record = $this->result->where('entity_id', $entityId)->first();
            if (! $record->entity) {
                continue;
            }
            $row = [];

            $row[] = $record->entity->title_short;
            foreach ($this->states as $case) {
                $item = $data->where('aggregate', $case['key'])->first();
                $row[] = $item?->count ?? 0;
            }
            $row[] = $this->getRateConvert($data, $successAggregate, $finalAggregate);
            $row[] = $record->entity->price;
            $row[] = $data->sum('count');
            $rows[] = $row;
        }

        $rows[] = $this->collectTotalRawData($rows, count($row ?? []));

        return $rows;
    }

    private function collectTotalRawData(array $rows, int $columnCount): array
    {
        $total = [];
        for ($index = 0; $index < $columnCount; $index++) {
            $value = 'مجموع';
            if ($index !== 0) {
                $value = array_sum(data_get($rows, "*.$index"));
            }
            if ($index === 6) {
                $value = PercentageCalculation::part($value / 100)->whole(count($rows))->calculate(2);
            }
            $total[] = $value;
        }

        return $total;
    }

    private function transformTableData(array $data): array
    {
        $rowCount = count($data);
        foreach ($data as $key => $datum) {
            foreach ($datum as $index => $item) {
                if ($index === 6) {
                    $data[$key][$index] = ($key + 1 === $rowCount) ? ('میانگین '.$item.'%') : ($item.'%');
                }
                if ($index === 7) {
                    $totalCount = $datum[8];
                    $data[$key][$index] = '('.PriceFormatter::summary($totalCount * $item).') '.$totalCount;
                }
                if ($key + 1 === $rowCount) {
                    if ($index > 0 && $index <= count($this->states)){
                        $totalPrice = PriceFormatter::summary($item * $datum[8]);
                        $data[$key][$index] = '('.$totalPrice.') '.$item;
                    }
                }
                if ($index === 8) {
                    unset($data[$key][$index]);
                }
            }
        }

        return $data;
    }

    private function transformChartData(): array
    {
        $datasets = [];
        $labels = [];
        foreach ($this->result->groupBy('entity_id') as $entityId => $data) {
            $record = $this->result->where('entity_id', $entityId)->first();
            if (! $record->entity) {
                continue;
            }

            $labels[] = $record->entity->title_short;

            foreach ($this->states as $case) {
                $row = $data->where('aggregate', $case['key'])->first();
                $datasets[$case['key']][] = $row?->count ?? 0;
            }
        }

        return [$labels, $datasets];
    }
}

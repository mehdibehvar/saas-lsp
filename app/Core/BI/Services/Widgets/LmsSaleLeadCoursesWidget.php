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

class LmsSaleLeadCoursesWidget extends BaseWidget implements WidgetTabable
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
            $states = collect(StatePosition::cases());
            $groupByColumn = 'current_state_position';
        } else {
            $workflowId = $workflows->first()->id;
            $states = $this->getWorkflowStates($workflowId);
            $groupByColumn = 'state_id';
        }
        $this->states = $this->transformState($states);

        $this->result = $this->getTaskData($groupByColumn);
    }

    public function chart(): Chart
    {
        list($labels, $datasets) = $this->transformChartData();

        $chart = (new Chart())
            ->setLabels($labels)
            ->isStacked();

        foreach ($this->states as $case) {
            $dataset = $datasets[$case['key_alias']] ?? [];
            if (empty(array_filter($dataset, static fn ($item) => 0 !== $item))) {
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

        $rawData = $this->collectRawData($head);
        $rows = $this->transformTableData($rawData);

        return (new Table())
            ->setHead($head)
            ->setBody($rows);
    }

    public function getTaskData(string $groupBy): Collection
    {
        $with = 'state_id' === $groupBy ? ['entity:id,title,price', 'state:id,name_fa,position'] : ['entity:id,title,price'];

        $query = Task::query()
            ->selectRaw("entity_id ,entity_type")
            ->with($with)
            ->whereHas(
                'workflow',
                static fn ($query) => $query
                    ->where('type', WorkflowType::Sale)
            )
            ->where('entity_type', 'lms_products')
            ->where('created_at', '>=', now()->subMonths(3))
            ->groupBy('entity_id')
            ->having('total', '>', 10);

        $totalStatement = [];
        foreach ($this->states as $state) {
            $statement = "COUNT(CASE WHEN $groupBy = '{$state['key']}' THEN 1 END)";
            $totalStatement[] = $statement;
            $query->selectRaw("$statement as {$state['key_alias']}");
            if ($state['order_by_success']) {
                $query->orderByDesc($state['key_alias']);
            }
        }

        $totalStatement = implode(' + ', $totalStatement);
        $query->selectRaw("$totalStatement as total");

        return $query->get();
    }

    private function getWorkflows(): Collection
    {
        return Workflow::query()
            ->select('id')
            ->where('type', WorkflowType::Sale)
            ->get();
    }

    private function getWorkflowStates(int $workflowId): Collection
    {
        return WorkflowState::query()
            ->where('workflow_id', $workflowId)
            ->get(['id', 'name_fa', 'payload', 'position']);
    }

    private function transformState(Collection $states): array
    {
        $data = [];
        foreach ($states as $state) {
            $data[] = [
                'key' => $state instanceof StatePosition ? $state->value : $state['id'],
                'name' => $state instanceof StatePosition ? $state->toUserSidePersian() : $state['name_fa'],
                'color' => $state instanceof StatePosition ? ColorEnum::convert($state->colorClass()) : $state['payload']['color'],
                'state' => $state instanceof StatePosition ? $state : $state['position'],
                'key_alias' => str($state instanceof StatePosition ? $state->value : 'id_'.$state['id'])->replace('-', '_')->value(),
                'order_by_success' => $state instanceof StatePosition ? $state->isFinalSuccess() : $state['position']->isFinalSuccess(),
            ];
        }

        return $data;
    }

    private function getAggregateByStatePosition(array $states, array $statePositions): array
    {
        $aggregate = [];
        foreach ($states as $state) {
            if (\in_array($state['state'], $statePositions, true)) {
                $aggregate[] = $state['key_alias'];
            }
        }

        return $aggregate;
    }

    private function getRateConvert(object $object, array $successAggregate, array $finalAggregate): float
    {
        $success = 0;
        foreach ($successAggregate as $item) {
            $success += $object->{$item};
        }
        $final = 0;
        foreach ($finalAggregate as $item) {
            $final += $object->{$item};
        }

        return PercentageCalculation::part($success)->whole($final)->calculate(2);
    }

    private function collectRawData(array &$head): array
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
        foreach ($this->result as $record) {
            if (! $record->entity) {
                continue;
            }
            $row = [];

            $row[] = $record->entity->title_short;
            foreach ($this->states as $case) {
                $column = $case['key_alias'];
                $row[] = $record->{$column};
            }
            $row[] = $this->getRateConvert($record, $successAggregate, $finalAggregate);
            $row[] = $record->entity->price;
            $row[] = $record->total;
            $rows[] = $row;
        }

        foreach ($rows as $index => $row) {
            foreach ($row as $key => $value) {
                $dataset = data_get($rows, "*.$key");
                if (empty(array_filter($dataset))) {
                    unset($head[$key]);
                    unset($rows[$index][$key]);
                }
            }
        }

        $rows[] = $this->collectTotalRawData($rows, \count($row ?? []));

        return $rows;
    }

    private function collectTotalRawData(array $rows, int $columnCount): array
    {
        $total = [];
        for ($index = 0; $index < $columnCount; ++$index) {
            $value = 'مجموع';
            if (0 !== $index) {
                $value = array_sum(data_get($rows, "*.{$index}"));
            }
            if (6 === $index) {
                $value = PercentageCalculation::part($value / 100)->whole(\count($rows))->calculate(2);
            }
            $total[] = $value;
        }

        return $total;
    }

    private function transformTableData(array $data): array
    {
        $rowCount = \count($data);
        foreach ($data as $key => $datum) {
            foreach ($datum as $index => $item) {
                if (6 === $index) {
                    $data[$key][$index] = ($key + 1 === $rowCount) ? ('میانگین '.$item.'%') : ($item.'%');
                }
                if (7 === $index) {
                    $totalCount = $datum[8];
                    $data[$key][$index] = '('.PriceFormatter::summary($totalCount * $item).') '.$totalCount;
                }
                if ($key + 1 === $rowCount) {
                    if ($index > 0 && $index <= \count($this->states)) {
                        $totalPrice = PriceFormatter::summary($item * $datum[8]);
                        $data[$key][$index] = '('.$totalPrice.') '.$item;
                    }
                }
                if (8 === $index) {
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
        foreach ($this->result as $record) {
            if (! $record->entity) {
                continue;
            }

            $labels[] = $record->entity->title_short;

            foreach ($this->states as $case) {
                $column = $case['key_alias'];
                $count = $record->{$column};
                $datasets[$case['key_alias']][] = $count;
            }
        }

        return [$labels, $datasets];
    }
}

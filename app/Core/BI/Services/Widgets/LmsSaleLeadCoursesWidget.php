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
use App\Core\BI\Utilities\DynamicTable;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\General\Utilities\PriceFormatter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class LmsSaleLeadCoursesWidget extends BaseWidget implements WidgetTabable
{
    private DynamicTable $table;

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

        $result = $this->getTaskData($groupByColumn);

        $columns = $this->makeColumns();

        $this->table = (new DynamicTable($columns, $result))->process();
    }

    public function chart(): Chart
    {
        $chart = (new Chart())
            ->setLabels($this->table->getColumnData('title'))
            ->isStacked()
            ->rotateOn();

        foreach ($this->states as $state) {
            $chart->setDataset(
                $state['name'],
                'column',
                $this->table->getColumnData($state['key']),
                $state['color']
            );
        }

        return $chart;
    }

    public function table(): Table
    {
        return (new Table())
            ->setHead($this->table->getLabels())
            ->setBody($this->table->addSumRow()->getBody());
    }

    public function getTaskData(string $groupBy): Collection
    {
        $with = 'state_id' === $groupBy ? ['entity:id,title,price', 'state:id,name_fa,position'] : ['entity:id,title,price'];

        $query = Task::query()
            ->selectRaw("entity_id ,entity_type")
            ->with($with)
            ->hasMorph('entity', ['lms_products'])
            ->whereHas(
                'workflow',
                static fn ($query) => $query
                    ->where('type', WorkflowType::SALES)
            )
            ->where('entity_type', 'lms_products')
            ->where('created_at', '>=', now()->subMonths(3))
            ->groupBy('entity_id')
            ->having('total', '>', 10);

        $totalStatement = [];
        foreach ($this->states as $state) {
            $statement = "COUNT(CASE WHEN $groupBy = '{$state['case']}' THEN 1 END)";
            $totalStatement[] = $statement;
            $query->selectRaw("$statement as {$state['key']}");
            if ($state['order_by_success']) {
                $query->orderByDesc($state['key']);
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
            ->where('type', WorkflowType::SALES)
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
                'case' => $state instanceof StatePosition ? $state->value : $state['id'],
                'name' => $state instanceof StatePosition ? $state->toUserSidePersian() : $state['name_fa'],
                'color' => $state instanceof StatePosition ? ColorEnum::convert($state->colorClass()) : $state['payload']['color'],
                'state' => $state instanceof StatePosition ? $state : $state['position'],
                'key' => str($state instanceof StatePosition ? $state->value : 'id_'.$state['id'])->replace('-', '_')->value(),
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
                $aggregate[] = $state['key'];
            }
        }

        return $aggregate;
    }

    private function getRateConvert(Model $model, array $successAggregate, array $finalAggregate): float
    {
        $success = 0;
        foreach ($successAggregate as $item) {
            $success += $model->{$item};
        }
        $final = 0;
        foreach ($finalAggregate as $item) {
            $final += $model->{$item};
        }

        return PercentageCalculation::part($success)->whole($final)->calculate(2);
    }

    public function makeColumns(): array
    {
        $finalAggregate = $this->getAggregateByStatePosition($this->states, [
            StatePosition::FinalClosed,
            StatePosition::FinalFailed,
            StatePosition::FinalSuccess,
        ]);
        $successAggregate = $this->getAggregateByStatePosition($this->states, [
            StatePosition::FinalSuccess,
        ]);

        $columns[] = [
            'key' => 'title',
            'label' => 'دوره',
            'shouldDisplay' => function ($row, $data) {
                return true;
            },
            'format' => function ($row) {
                return data_get($row, 'entity.title_short');
            },
            'calculateSum' => function ($data) {
                return 'مجموع';
            }
        ];
        foreach ($this->states as $state) {
            $columns[] = [
                'key' => $state['key'],
                'label' => $state['name'],
                'shouldDisplay' => function ($row, $data) use ($state) {
                    $count = 0;
                    foreach ($data as $item) {
                        $count += $item[$state['key']];
                    }
                    return $count > 0;
                },
                'format' => function ($row) use ($state) {
                    return $row[$state['key']];
                },
                'calculateSum' => function ($data) use ($state) {
                    $price = 0;
                    $totalCount = 0;
                    foreach ($data as $row) {
                        $totalCount += $row->{$state['key']};
                        $price += ($row->entity->price * $row->{$state['key']});
                    }
                    $price = PriceFormatter::summary($price);

                    return "($price) $totalCount";
                }
            ];
        }
        $columns[] = [
            'key' => 'conversion_percent',
            'label' => 'درصد تبدیل',
            'shouldDisplay' => function ($row, $data) {
                return true;
            },
            'format' => function ($value) use ($successAggregate, $finalAggregate) {
                $percent = $this->getRateConvert($value, $successAggregate, $finalAggregate);

                return "$percent%";
            },
            'calculateSum' => function ($data) use ($successAggregate, $finalAggregate) {
                $percent = 0;
                foreach ($data as $item) {
                    $percent += $this->getRateConvert($item, $successAggregate, $finalAggregate);
                }

                $percent = PercentageCalculation::part($percent / 100)->whole(count($data))->calculate(2);
                return "میانگین %$percent";
            }
        ];
        $columns[] = [
            'key' => 'total_row',
            'label' => 'جمع ردیف',
            'shouldDisplay' => function ($row, $data) {
                return true;
            },
            'format' => function ($row) {
                $totalCount = array_sum($row->only(data_get($this->states, '*.key')));
                $price = PriceFormatter::summary($row->entity->price * $totalCount);

                return "($price) $totalCount";
            },
            'calculateSum' => function ($data) {
                $price = 0;
                $totalCount = 0;
                $keys = data_get($this->states, '*.key');
                foreach ($data as $row) {
                    $totalCount += array_sum($row->only($keys));
                    $price += $row->entity->price;
                }
                $price = PriceFormatter::summary($price * $totalCount);

                return "($price) $totalCount";
            }
        ];
        return $columns;
    }
}

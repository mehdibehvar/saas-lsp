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
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\General\Utilities\PercentageCalculation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LmsSaleTeamStatsWidget extends BaseWidget implements WidgetTabable
{
    private DynamicTable $table;

    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'وضعیت پیگیری افراد')
            ->make('table', 'table', 'نمایش جدولی');
    }

    public function init(): void
    {
        $taskData = $this->getTaskData();
        $followupData = $this->getFollowupData();

        $taskData->map(function ($task) use ($followupData) {
            $followup = $followupData
                ->where('owner_id', $task->owner_id)
                ->where('current_state_position', $task->current_state_position->value)
                ->first();

            $task->followup_count = $followup->count ?? 0;
        });

        $columns = $this->makeColumns();

        $this->table = (new DynamicTable($columns, $taskData->groupBy('owner_id')))->process();
    }

    public function chart(): Chart
    {
        $chart = (new Chart())
            ->setLabels($this->table->getColumnData('title'))
            ->isStacked();

        $data = [
            [
                'title' => 'کل پیگیری‌ها',
                'data' => $this->table->getColumnData('total_followup'),
                'color' => ColorEnum::Primary,
                'type' => 'line'
            ],
            [
                'title' => 'موفق',
                'data' => $this->table->getColumnData('success_task'),
                'color' => ColorEnum::Success,
                'type' => 'column'
            ],
            [
                'title' => 'ناموفق',
                'data' => $this->table->getColumnData('fail_task'),
                'color' => ColorEnum::Danger,
                'type' => 'column'
            ],
            [
                'title' => 'بسته',
                'data' => $this->table->getColumnData('close_task'),
                'color' => ColorEnum::Secondary60,
                'type' => 'column'
            ],
            [
                'title' => 'تسک‌های باز',
                'data' => $this->table->getColumnData('open_task'),
                'color' => ColorEnum::Orange,
                'type' => 'column'
            ],
        ];

        foreach ($data as $datum) {
            if (empty(array_filter($datum['data']))) {
                continue;
            }
            $chart->setDataset(
                $datum['title'],
                $datum['type'],
                $datum['data'],
                $datum['color']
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

    public function getTaskData(): Collection
    {
        return Task::query()
            ->selectRaw("COUNT(bpms_tasks.id) as count,
             owner_id, 
             current_state_position, 
             AVG(TIMESTAMPDIFF(MINUTE, bpms_tasks.created_at, finalized_at)) AS avg_conversion_time, 
             display_name, 
             real_name")
            ->join('users', 'users.id', '=', 'bpms_tasks.owner_id')
            ->join('bpms_workflows', 'bpms_workflows.id', '=', 'bpms_tasks.workflow_id')
            ->where('bpms_workflows.type', WorkflowType::Sale->value)
            ->where('entity_type', 'lms_products')
            ->where('bpms_tasks.created_at', '>=', verta()->subMonths(3)->toCarbon())
            ->groupBy('owner_id', 'current_state_position')
            ->orderBy('owner_id')
            ->get();
    }

    public function getFollowupData(): Collection
    {
        return Followup::query()
            ->selectRaw("COUNT(bpms_followups.id) as count, owner_id, current_state_position")
            ->join('bpms_tasks', 'bpms_followups.task_id', '=', 'bpms_tasks.id')
            ->join('bpms_workflows', 'bpms_workflows.id', '=', 'bpms_tasks.workflow_id')
            ->join('users', 'users.id', '=', 'bpms_tasks.owner_id')
            ->where('bpms_workflows.type', WorkflowType::Sale->value)
            ->where('bpms_followups.type', FollowupType::Followup->value)
            ->where('entity_type', 'lms_products')
            ->where('bpms_tasks.created_at', '>=', verta()->subMonths(3)->toCarbon())
            ->groupBy('owner_id', 'current_state_position')
            ->orderBy('owner_id')
            ->get();
    }

    public function makeColumns(): array
    {
        return [
            [
                'key' => 'title',
                'label' => 'فرد',
                'shouldDisplay' => function ($row, $data) {
                    return true;
                },
                'format' => function ($row) {
                    $record = $row->first();
                    return $record->display_name ?? $record->real_name;
                },
                'calculateSum' => function ($data) {
                    return 'مجموع';
                }
            ],
            [
                'key' => 'total_task',
                'label' => 'کل تسک‌ها',
                'shouldDisplay' => function ($row, $data) {
                    return $data->flatten()->sum('count') > 0;
                },
                'format' => function ($row) {
                    return $row->sum('count');
                },
                'calculateSum' => function ($data) {
                    return $data->flatten()->sum('count');
                }
            ],
            [
                'key' => 'total_followup',
                'label' => 'کل پیگیری‌ها',
                'shouldDisplay' => function ($row, $data) {
                    return $data->flatten()->sum('followup_count') > 0;
                },
                'format' => function ($row) {
                    return $row->sum('followup_count');
                },
                'calculateSum' => function ($data) {
                    return $data->flatten()->sum('followup_count');
                }
            ],
            [
                'key' => 'open_task',
                'label' => 'تسک‌های باز',
                'shouldDisplay' => function ($row, $data) {
                    return $data->flatten()
                            ->whereIn('current_state_position', [StatePosition::Start, StatePosition::Middle])
                            ->sum('count') > 0;
                },
                'format' => function ($row) {
                    return $row
                        ->whereIn('current_state_position', [StatePosition::Start, StatePosition::Middle])
                        ->sum('count');
                },
                'calculateSum' => function ($data) {
                    return $data->flatten()
                        ->whereIn('current_state_position', [StatePosition::Start, StatePosition::Middle])
                        ->sum('count');
                }
            ],
            [
                'key' => 'fail_task',
                'label' => 'تسک‌های ناموفق',
                'shouldDisplay' => function ($row, $data) {
                    return $data->flatten()
                            ->where('current_state_position', StatePosition::FinalFailed)
                            ->sum('count') > 0;
                },
                'format' => function ($row) {
                    return $row
                        ->where('current_state_position', StatePosition::FinalFailed)
                        ->sum('count');
                },
                'calculateSum' => function ($data) {
                    return $data->flatten()
                        ->where('current_state_position', StatePosition::FinalFailed)
                        ->sum('count');
                }
            ],
            [
                'key' => 'success_task',
                'label' => 'تسک‌های موفق',
                'shouldDisplay' => function ($row, $data) {
                    return $data->flatten()
                            ->where('current_state_position', StatePosition::FinalSuccess)
                            ->sum('count') > 0;
                },
                'format' => function ($row) {
                    return $row
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');
                },
                'calculateSum' => function ($data) {
                    return $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');
                }
            ],
            [
                'key' => 'close_task',
                'label' => 'تسک‌های بسته',
                'shouldDisplay' => function ($row, $data) {
                    return $data->flatten()
                            ->where('current_state_position', StatePosition::FinalClosed)
                            ->sum('count') > 0;
                },
                'format' => function ($row) {
                    return $row
                        ->where('current_state_position', StatePosition::FinalClosed)
                        ->sum('count');
                },
                'calculateSum' => function ($data) {
                    return $data->flatten()
                        ->where('current_state_position', StatePosition::FinalClosed)
                        ->sum('count');
                }
            ],
            [
                'key' => 'conversion_time',
                'label' => 'زمان تبدیل',
                'shouldDisplay' => function ($row, $data) {
                    $averageConversionTime = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('avg_conversion_time');

                    $average = $averageConversionTime ? round($averageConversionTime / 60) : 0;

                    return $average > 0;
                },
                'format' => function ($row) {
                    $averageConversionTime = $row
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('avg_conversion_time');

                    $average = $averageConversionTime ? round($averageConversionTime / 60) : 0;

                    return (int) $average.' ساعت';
                },
                'calculateSum' => function ($data) {
                    $averageConversionTime = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('avg_conversion_time');

                    $average = $averageConversionTime ? round($averageConversionTime / 60) : 0;

                    return "میانگین $average ساعت";
                }
            ],
            [
                'key' => 'conversion_followup_rate',
                'label' => 'نرخ پیگیری تبدیل',
                'shouldDisplay' => function ($row, $data) {
                    $successFollowup = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('followup_count');

                    $totalTask = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');

                    $percent = $successFollowup && $totalTask ? round($successFollowup / $totalTask, 2) : 0;

                    return $percent > 0;
                },
                'format' => function ($row) {
                    $successFollowup = $row
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('followup_count');

                    $totalTask = $row
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');

                    return $successFollowup && $totalTask ? round($successFollowup / $totalTask, 2) : 0;
                },
                'calculateSum' => function ($data) {
                    $successFollowup = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('followup_count');

                    $totalTask = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');

                    $percent = $successFollowup && $totalTask ? round($successFollowup / $totalTask, 2) : 0;

                    return "میانگین $percent";
                }
            ],
            [
                'key' => 'conversion_rate',
                'label' => 'نرخ تبدیل',
                'shouldDisplay' => function ($row, $data) {
                    $successTask = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');

                    $totalTask = $data->flatten()
                        ->whereIn('current_state_position', [StatePosition::FinalSuccess, StatePosition::FinalFailed])
                        ->sum('count');

                    $percent = PercentageCalculation::part($successTask)->whole($totalTask)->calculate(1);

                    return $percent > 0;
                },
                'format' => function ($row) {
                    $successTask = $row
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');

                    $totalTask = $row
                        ->whereIn('current_state_position', [StatePosition::FinalSuccess, StatePosition::FinalFailed])
                        ->sum('count');

                    $percent = PercentageCalculation::part($successTask)->whole($totalTask)->calculate(1);

                    return "$percent%";
                },
                'calculateSum' => function ($data) {
                    $successTask = $data->flatten()
                        ->where('current_state_position', StatePosition::FinalSuccess)
                        ->sum('count');

                    $totalTask = $data->flatten()
                        ->whereIn('current_state_position', [StatePosition::FinalSuccess, StatePosition::FinalFailed])
                        ->sum('count');

                    $percent = PercentageCalculation::part($successTask)->whole($totalTask)->calculate(1);

                    return "میانگین %$percent";
                }
            ],
        ];
    }
}

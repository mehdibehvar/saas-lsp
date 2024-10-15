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

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetFilterable;
use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\PeriodicWidgetMaker;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SalesChartWidget extends BaseWidget implements WidgetTabable, WidgetFilterable
{
    public function structure(): Structure
    {
        $userSum    = $this->users->sum();
        $studentSum = $this->students->sum();
        $saleSum    = $this->sales->sum();
        $title      = "{$userSum} کاربر، {$studentSum} دانشجو، " . nice_price($saleSum);

        return (new Structure($this))
            ->make('chart', 'chart', 'فروش کلی')
            ->make('table', 'table', 'جزئیات')
            ->addTitle($title)
        ;
    }

    public function init(): void
    {
        $periodicWidgetMaker = new PeriodicWidgetMaker($this->startDate, $this->endDate, $this->period);

        $this->labels = $periodicWidgetMaker->makeLabels($this->getDisplayFormat());

        $this->users = $periodicWidgetMaker->makeData(
            $this->getGroupedData(User::query())
        );
        $this->students = $periodicWidgetMaker->makeData(
            $this->getGroupedData(Enrollment::query()->has('entity'))
        );
        $this->sales = $periodicWidgetMaker->makeData(
            $this->getGroupedData(AccountingDocument::query(), 'SUM(sum_amount)')
        );
    }

    public function chart(): Chart
    {
        return (new Chart())
            ->setLabels($this->labels)
            ->setDataset('فروش', 'column', $this->sales, ColorEnum::Success)
            ->setDataset('کاربر', 'line', $this->users, ColorEnum::Primary)
            ->setDataset('دانشجو', 'line', $this->students, ColorEnum::Secondary)
            ->withToolbar()
        ;
    }

    public function table(): Table
    {
        $collection = [];
        $userSum    = 0;
        $studentSum = 0;
        $saleSum    = 0;
        foreach ($this->labels as $index => $label) {
            $userSum    += $this->users[$index];
            $studentSum += $this->students[$index];
            $saleSum    += $this->sales[$index];
            $collection[] = [
                $label,
                $this->users[$index],
                $this->students[$index],
                summary_nice_price($this->sales[$index]),
            ];
        }
        $collection[] = [
            'مجموع',
            $userSum,
            $studentSum,
            summary_nice_price($saleSum),
        ];

        return (new Table())
            ->setHead([
                'دوره',
                'کاربر',
                'دانشجو',
                'فروش',
            ])
            ->setBody($collection)
        ;
    }

    public function getGroupedData(Builder $query, string $aggregate = 'COUNT(id)'): Collection
    {
        return $query->selectRaw("{$aggregate} as value, {$this->getPeriodDateFormat()} as date")
            ->where('created_at', '>=', $this->startDate)
            ->where('created_at', '<', $this->endDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}

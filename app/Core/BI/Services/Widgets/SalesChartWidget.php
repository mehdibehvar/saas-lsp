<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetFilterable;
use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\PeriodicWidgetMaker;
use App\Core\BI\Services\Types\ChartType;
use App\Core\BI\Services\Types\StructureType;
use App\Core\BI\Services\Types\TableType;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SalesChartWidget extends BaseWidget implements WidgetTabable, WidgetFilterable
{
    public function structure(): StructureType
    {
        return (new StructureType($this))
            ->make('chart', 'chart', 'فروش کلی')
            ->make('table', 'table', 'جزئیات');
    }

    public function init()
    {
        $periodicWidgetMaker = new PeriodicWidgetMaker($this->startDate, $this->endDate, $this->period);

        $this->labels = $periodicWidgetMaker->makeLabels($this->getDisplayFormat());

        $this->users = $periodicWidgetMaker->makeData($this->getGroupedData(User::query(), 'COUNT(id)'));
        $this->students = $periodicWidgetMaker->makeData($this->getGroupedData(Enrollment::query(), 'COUNT(id)'));
        $this->sales = $periodicWidgetMaker->makeData($this->getGroupedData(AccountingDocument::query(), 'SUM(sum_amount)'));

        $userSum = $this->users->sum();
        $studentSum = $this->students->sum();
        $saleSum = $this->sales->sum();
        $this->titleTab = "$userSum کاربر، $studentSum دانشجو، ".nice_price($saleSum);
    }

    public function chart(): ChartType
    {
        return (new ChartType)
            ->setLabels($this->labels)
            ->setDataset('فروش', 'column', $this->sales, ColorEnum::Green)
            ->setDataset('کاربر', 'line', $this->users, ColorEnum::Blue)
            ->setDataset('دانشجو', 'line', $this->students, ColorEnum::Secondary)
            ->withToolbar();
    }

    public function table(): TableType
    {
        $collection = [];
        $userSum = 0;
        $studentSum = 0;
        $saleSum = 0;
        foreach ($this->labels as $index => $label) {
            $userSum += $this->users[$index];
            $studentSum += $this->students[$index];
            $saleSum += $this->sales[$index];
            $collection[] = [
                $label,
                $this->users[$index],
                $this->students[$index],
                nice_price($this->sales[$index], summary: true),
            ];
        }
        $collection[] = [
            'مجموع',
            $userSum,
            $studentSum,
            nice_price($saleSum, summary: true)
        ];

        return (new TableType())
            ->setHead([
                'دوره',
                'کاربر',
                'دانشجو',
                'فروش',
            ])
            ->setBody($collection);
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
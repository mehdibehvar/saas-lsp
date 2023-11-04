<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\ChartType;

class LmsStatsWidget extends BaseWidget
{
    public function hasTab(): bool
    {
        return true;
    }

    public function getStructure(): array
    {
        return [
            [
                'type' => 'chart',
                'title' => 'ثبت نام سیستم آموزشی ویدیویی',
                'method' => 'chart',
            ],
            [
                'type' => 'chart',
                'title' => 'ثبت نام سیستم آموزشی هاروارد',
                'method' => 'chart1',
            ]
        ];
    }

    public function chart(): ChartType
    {
        $data3 = [];
        $data4 = [];
        $labels = [];
        for ($i = 0; $i < 14; $i++) {
            $labels[] = verta(now()->subDays(14 - $i))->format('%d %B');
            $data3[] = random_int(10000, 100000);
            $data4[] = random_int(10000, 100000);
        }

        return (new ChartType)
            ->setTitle('ثبت نام سیستم آموزشی ویدیویی')
            ->setLabels($labels)
            ->setDataset('فروش', 'line', $data3)
            ->setDataset('ثبت نام', 'column', $data4);
    }

    public function chart1(): ChartType
    {
        $data3 = [];
        $data4 = [];
        $labels = [];
        for ($i = 0; $i < 14; $i++) {
            $labels[] = verta(now()->subDays(14 - $i))->format('%d %B');
            $data3[] = random_int(10000, 100000);
            $data4[] = random_int(10000, 100000);
        }

        return (new ChartType)
            ->setTitle('ثبت نام سیستم آموزشی هاروارد')
            ->setLabels($labels)
            ->setDataset('فروش', 'line', $data3)
            ->setDataset('ثبت نام', 'column', $data4);
    }
}
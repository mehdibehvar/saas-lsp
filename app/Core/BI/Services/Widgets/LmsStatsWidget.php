<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;

class LmsStatsWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'ثبت نام سیستم آموزشی ویدیویی')
            ->make('chart', 'chart1', 'ثبت نام سیستم آموزشی هاروارد');
    }

    public function chart(): Chart
    {
        $data3 = [];
        $data4 = [];
        $labels = [];
        for ($i = 0; $i < 14; $i++) {
            $labels[] = verta(now()->subDays(14 - $i))->format('%d %B');
            $data3[] = random_int(10000, 100000);
            $data4[] = random_int(10000, 100000);
        }

        return (new Chart)
            ->setTitle('ثبت نام سیستم آموزشی ویدیویی')
            ->setLabels($labels)
            ->setDataset('فروش', 'line', $data3, ColorEnum::Secondary)
            ->setDataset('ثبت نام', 'column', $data4, ColorEnum::Primary);
    }

    public function chart1(): Chart
    {
        $data3 = [];
        $data4 = [];
        $labels = [];
        for ($i = 0; $i < 14; $i++) {
            $labels[] = verta(now()->subDays(14 - $i))->format('%d %B');
            $data3[] = random_int(10000, 100000);
            $data4[] = random_int(10000, 100000);
        }

        return (new Chart)
            ->setTitle('ثبت نام سیستم آموزشی هاروارد')
            ->setLabels($labels)
            ->setDataset('فروش', 'line', $data3, ColorEnum::Warning)
            ->setDataset('ثبت نام', 'column', $data4, ColorEnum::Danger);
    }
}
<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;

class CustomerSaleTimesWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'زمان خرید مشتری')
            ->make('table', 'table', 'آمار');
    }

    public function chart(): Chart
    {
        $data1 = [];
        $data2 = [];
        $data3 = [];
        $labels = [];
        for ($i = 0; $i < 14; $i++) {
            $labels[] = verta(now()->subDays(14 - $i))->format('%d %B');
            $data1[] = random_int(10000, 100000);
            $data2[] = random_int(10000, 100000);
            $data3[] = random_int(10000, 100000);
        }

        return (new Chart)
            ->setTitle('زمان خرید مشتری')
            ->setLabels($labels)
            ->setDataset('دوره آموزشی ویدیویی', 'scatter', $data1, ColorEnum::Danger)
            ->setDataset('دوره آموزشی هاروارد', 'scatter', $data2, ColorEnum::Primary)
            ->setDataset('محصول فروشگاهی', 'scatter', $data3, ColorEnum::Secondary)
            ->isGridX()
            ->isGridY();
    }

    public function table(): Table
    {
        return (new Table())
            ->setHead([
                'کاربر',
                'فروش',
                'نرخ تبدیل',
                'پیگیری',
                'تسک',
                'موفق',
                'ناموفق',
                'باز',
                'میانگین فروش',
                'میانگین پیگیری',
                'میانگین زمان تبدیل',
            ])
            ->setBody([
                [
                    'مهرداد دادخواه',
                    '1000000',
                    '5٪',
                    '102',
                    '20',
                    '10',
                    '5',
                    '0',
                    '3000000',
                    '3.2',
                    '12.3 ساعت',
                ],
                [
                    'محمد قربانی',
                    '1000000',
                    '5٪',
                    '102',
                    '20',
                    '10',
                    '5',
                    '0',
                    '3000000',
                    '3.2',
                    '12.3 ساعت',
                ],
                [
                    'علی خسروی',
                    '1000000',
                    '5٪',
                    '102',
                    '20',
                    '10',
                    '5',
                    '0',
                    '3000000',
                    '3.2',
                    '12.3 ساعت',
                ],
                [
                    'امیر صالحب',
                    '1000000',
                    '5٪',
                    '102',
                    '20',
                    '10',
                    '5',
                    '0',
                    '3000000',
                    '3.2',
                    '12.3 ساعت',
                ],
            ]);
    }
}
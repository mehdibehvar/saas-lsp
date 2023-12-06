<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;

class FinanceWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'گزارش مالی')
            ->make('table', 'table', 'آمار');
    }

    public function chart(): Chart
    {
        $data3 = [];
        $data4 = [];
        $labels = [];
        for ($i = 0; $i < 8; $i++) {
            $labels[] = 'team'.($i + 1);
            $data3[] = random_int(10000, 100000);
            $data4[] = random_int(10000, 100000);
        }

//        $collect = (new ChartType)
//            ->setTitle('گزارش مالی')
//            ->setSubtitle('پول های امده و رفته')
//            ->setLabels($labels)
//            ->setDataset('ali', 'bar', $data3)
//            ->setDataset('mohammad', 'line', $data4)
//            ->getOptions();

        return (new Chart)
            ->setTitle('گزارش مالی')
            ->setSubtitle('پول های امده و رفته')
            ->setLabels($labels)
            ->setDataset('ali', 'pie', $data3, ColorEnum::Danger);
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
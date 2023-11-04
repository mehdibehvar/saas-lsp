<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\ChartType;
use App\Core\BI\Services\Types\TableType;

class CustomerSaleTimesWidget extends BaseWidget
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
                'title' => 'زمان خرید مشتری',
                'method' => 'chart',
            ],
            [
                'type' => 'table',
                'title' => 'آمار',
                'method' => 'table',
            ]
        ];
    }

    public function chart(): ChartType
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

        return (new ChartType)
            ->setTitle('زمان خرید مشتری')
            ->setLabels($labels)
            ->setDataset('دوره آموزشی ویدیویی', 'scatter', $data1)
            ->setDataset('دوره آموزشی هاروارد', 'scatter', $data2)
            ->setDataset('محصول فروشگاهی', 'scatter', $data3)
            ->isGridX()
            ->isGridY();
    }

    public function table(): TableType
    {
        return (new TableType())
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
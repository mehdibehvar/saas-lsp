<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Types\ChartType;
use App\Core\BI\Services\Types\TableType;

class FinanceWidget extends BaseWidget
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
                'title' => 'گزارش مالی',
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
        $data3 = [];
        $data4 = [];
        $labels = [];
        for ($i = 0; $i < 14; $i++) {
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

        return (new ChartType)
            ->setTitle('گزارش مالی')
            ->setSubtitle('پول های امده و رفته')
            ->setLabels($labels)
            ->setDataset('ali', 'pie', $data3);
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
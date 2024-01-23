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

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Support\Collection;

class TeacherCourseSalesChartWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'پرفروش‌ترین دوره‌های من')
            ->make('table', 'table', 'لیست')
        ;
    }

    public function init(): void
    {
        $productIds = Product::query()
            ->whereHas('userFaculty',
                fn ($query) => $query->where('user_id', $this->user->id)
                    ->where('lms_product_faculty.type', FacultyType::Teacher)
            )
            ->get(['id'])->pluck('id')->toArray()
        ;

        $sales          = $this->getSaleData($productIds);
        $salesLastMonth = $this->getSaleLastMonthData($productIds);
        $students       = $this->getStudentData($productIds);

        $this->data = $this->makeLabelData($sales, $students, $salesLastMonth);
    }

    public function chart(): Chart
    {
        return (new Chart())
            ->setLabels($this->data->pluck('title')->toArray())
            ->setDataset('پرفروش‌ترین دوره‌های من', 'pie', $this->data->pluck('salePercent')->toArray())
            ->setColors(ColorEnum::list())
            ->withLabels()
            ->legendPosition('right')
        ;
    }

    public function table(): Table
    {
        $collection = [];
        foreach ($this->data as $item) {
            $collection[] = [
                $item['title'],
                $item['student'],
                summary_nice_price($item['sailLastMonth']),
                summary_nice_price($item['sale']),
            ];
        }

        return (new Table())
            ->setHead([
                'دوره',
                'دانشجو',
                'ماه اخیر',
                'کل',
            ])
            ->setBody($collection)
        ;
    }

    public function getStudentData(array $productIds): Collection
    {
        return Enrollment::selectRaw('id, entity_type, entity_id, COUNT(entity_id) as value')
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_id', $productIds)
            ->with('entity')
            ->groupBy('entity_id')
            ->orderBy('entity_id')
            ->get()
        ;
    }

    public function getSaleData(array $productIds): Collection
    {
        return AccountingRecord::selectRaw('lms_products.id, lms_products.title, SUM(creditor_amount) as value')
            ->join('accounting_documents', 'accounting_documents.id', '=', 'accounting_records.document_id')
            ->join('lms_products', 'lms_products.id', '=', 'accounting_documents.entity_id')
            ->where('accounting_records.entity_type', 'users')
            ->where('accounting_records.entity_Id', $this->user->id)
            ->where('accounting_documents.entity_type', 'lms_products')
            ->whereIn('accounting_documents.entity_id', $productIds)
            ->where('account_id', 30)
            ->groupBy('accounting_documents.entity_id')
            ->orderBy('accounting_documents.entity_id')
            ->get()
        ;
    }

    public function getSaleLastMonthData(array $productIds): Collection
    {
        return AccountingRecord::selectRaw('lms_products.id, lms_products.title, SUM(creditor_amount) as value')
            ->join('accounting_documents', 'accounting_documents.id', '=', 'accounting_records.document_id')
            ->join('lms_products', 'lms_products.id', '=', 'accounting_documents.entity_id')
            ->where('accounting_records.entity_type', 'users')
            ->where('accounting_records.entity_Id', $this->user->id)
            ->where('accounting_documents.entity_type', 'lms_products')
            ->whereIn('accounting_documents.entity_id', $productIds)
            ->where('account_id', 30)
            ->where('accounting_records.created_at', '>=', now()->subMonth()->startOfDay())
            ->where('accounting_records.created_at', '<', now()->endOfDay())
            ->groupBy('accounting_documents.entity_id')
            ->orderBy('accounting_documents.entity_id')
            ->get()
        ;
    }

    public function makeLabelData(
        Collection $sales,
        Collection $students,
        Collection $salesLastMonth
    ): Collection {
        $data         = collect();
        $sumSaleTotal = $sales->sum('value');
        foreach ($sales->sortByDesc('value') as $sale) {
            $saleValue = $sale->value;
            $student   = $students->where('id', $sale->id)->first();
            if (null !== $student) {
                $studentValue = $student->value;
            }
            $saleLastMonth = $salesLastMonth->where('id', $sale->id)->first();
            if (null !== $saleLastMonth) {
                $sailLastMonthValue = $saleLastMonth->value;
            }
            $data->push([
                'id'            => $sale->id,
                'title'         => trim(strtok($sale->title, '(')),
                'student'       => $studentValue       ?? 0,
                'sailLastMonth' => $sailLastMonthValue ?? 0,
                'sale'          => $saleValue,
                'salePercent'   => round($saleValue / $sumSaleTotal * 100, 1),
            ]);
        }

        return $data;
    }
}

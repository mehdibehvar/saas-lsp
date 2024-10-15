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
use App\Core\BI\Services\Enums\TableActionEnum;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Modal;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\QC\Entities\Review;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CourseSalesChartWidget extends BaseWidget implements WidgetTabable, WidgetFilterable
{
    public function structure(): Structure
    {
        $studentSum = $this->data->sum('student');
        $saleSum    = $this->data->sum('sale');
        $title      = "{$studentSum} دانشجو، " . nice_price($saleSum);

        return (new Structure($this))
            ->make('chart', 'chart', 'فروش دوره‌ها')
            ->make('table', 'table', 'جزئیات', false)
            ->addTitle($title)
        ;
    }

    public function init(): void
    {
        $studentCollection = $this->getStudentData();
        $saleCollection    = $this->getSaleData();

        $this->data = $this->makeLabelData($saleCollection, $studentCollection);
    }

    public function chart(): Chart
    {
        $data = $this->data->filter(static fn ($item) => $item['sale'] > 500000);

        return (new Chart())
            ->setLabels($data->pluck('title')->toArray())
            ->setDataset('فروش', 'column', $data->pluck('sale')->toArray(), ColorEnum::Success)
            ->setDataset('دانشجو', 'line', $data->pluck('student')->toArray(), ColorEnum::Primary)
            ->withToolbar()
            ->trimLabel()
        ;
    }

    public function table(): Table
    {
        $saleCompany  = $this->getSaleCompanyShare();
        $saleTeachers = $this->getSaleTeacherShare();

        $collection = [];
        foreach ($this->data as $item) {
            $saleItem = $saleCompany->where('id', $item['id'])->first();

            $collect = [
                $item['title'],
                $item['student'],
                summary_nice_price($item['sale']),
                summary_nice_price($saleItem->l7_share ?? 0),
            ];

            $teachers = $saleTeachers->where('id', $item['id']);
            foreach ($teachers as $teacher) {
                $collect[] = TableActionEnum::Tooltip->tooltipColumn(
                    $teacher['teacher_name'],
                    summary_nice_price($teacher['teacher_share']),
                );
            }
            for ($i = $teachers->count(); $i < 3; ++$i) {
                $collect[] = '-';
            }

            $collect[] = TableActionEnum::Ajax->ajaxColumn(
                'si-chart-column',
                route('dashboard.widget', [
                    'dashboard' => $this->dashboard,
                    'widget'    => $this->widget,
                    'method'    => 'detail',
                    'id'        => $item['id'],
                ])
            );

            $collection[] = $collect;
        }

        return (new Table())
            ->setHead([
                'دوره',
                'دانشجو',
                'فروش',
                'سهم شرکت',
                'مدرس اول',
                'مدرس دوم',
                'مدرس سوم',
                'عملیات',
            ])
            ->setBody($collection)
        ;
    }

    public function detail(): Modal
    {
        $courseId = $this->request->get('id');

        $course = Product::query()
            ->where('id', $courseId)
            ->first(['title'])
        ;

        $allStudents = Enrollment::query()
            ->has('entity')
            ->where('entity_id', $courseId)
            ->count()
        ;

        $allSales = AccountingDocument::query()
            ->where('entity_id', $courseId)
            ->sum('sum_amount')
        ;

        $result = AccountingDocument::query()
            ->select('entity_id', DB::raw('RANK() OVER (ORDER BY SUM(sum_amount) DESC) AS sales_rank'))
            ->whereIn('entity_type', ['lms_products', 'hlms_courses'])
            ->where('created_at', '>=', now()->subMonths(3))
            ->where('created_at', '<', now())
            ->groupBy('entity_id')
            ->orderBy('sales_rank')
            ->get()
        ;

        $document           = $result->where('entity_id', $courseId)->first();
        $rankLast3Month     = $document ? $document->sales_rank : null;
        $allCountLast3Month = $result->count();

        $result = AccountingDocument::query()
            ->select('entity_id', DB::raw('RANK() OVER (ORDER BY SUM(sum_amount) DESC) AS sales_rank'))
            ->whereIn('entity_type', ['lms_products', 'hlms_courses'])
            ->groupBy('entity_id')
            ->orderBy('sales_rank')
            ->get()
        ;

        $document = $result->where('entity_id', $courseId)->first();
        $rank     = $document ? $document->sales_rank : null;
        $allCount = $result->count();

        $query = Review::query()
            ->wherehas('entity', fn ($query) => $query->where('product_id', $courseId))
        ;

        $sumRate   = $query->sum('rate');
        $countRate = $query->count();
        $rate      = $countRate > 0 ? round($sumRate / $countRate, 1) : 0;

        return (new Modal())
            ->setHeaderTitle('آمار فروش دوره ' . $course->title)
            ->setItem('text', 'کل دانشجویان', "{$allStudents} نفر")
            ->setItem('text', 'کل فروش', nice_price($allSales))
            ->setItem('text', 'رتبه فروش در 3 ماه اخیر', "{$rankLast3Month} از {$allCountLast3Month}")
            ->setItem('text', 'رتبه فروش کلی', "{$rank} از {$allCount}")
            ->setItem('rate', 'رضایت', (string) $rate)
        ;
    }

    public function getStudentData(): Collection
    {
        return Enrollment::query()
            ->selectRaw('id, entity_type, entity_id, COUNT(entity_id) as value')
            ->has('entity')
            ->where('created_at', '>=', $this->startDate)
            ->where('created_at', '<', $this->endDate)
            ->whereIn('entity_type', ['lms_products', 'hlms_courses'])
            ->with('entity')
            ->groupBy('entity_id')
            ->orderBy('entity_id')
            ->get()
        ;
    }

    public function getSaleData(): Collection
    {
        return AccountingDocument::query()
            ->selectRaw('id, entity_type, entity_id, SUM(sum_amount) as value')
            ->where('created_at', '>=', $this->startDate)
            ->where('created_at', '<', $this->endDate)
            ->whereIn('entity_type', ['lms_products', 'hlms_courses'])
            ->with(['entity' => fn ($query) => $query->withTrashed()->select(['id', 'title'])])
            ->groupBy('entity_id')
            ->orderBy('entity_id')
            ->get()
        ;
    }

    public function getSaleCompanyShare(): Collection
    {
        return AccountingDocument::query()->selectRaw('lms_products.id, lms_products.title, SUM(
        (CASE WHEN accounting_records.account_id = 61 THEN accounting_records.creditor_amount else 0 end)
        -
        (CASE WHEN accounting_records.account_id = 30 THEN accounting_records.creditor_amount else 0 end)
    ) AS l7_share')
            ->join('accounting_records', 'accounting_documents.id', '=', 'accounting_records.document_id')
            ->join('lms_products', 'lms_products.id', '=', 'accounting_documents.entity_id')
            ->where('accounting_documents.entity_type', 'lms_products')
            ->where('accounting_documents.type', 'sale')
            ->whereNotNull('accounting_documents.paid_at')
            ->whereNull('accounting_documents.deleted_at')
            ->where('accounting_documents.created_at', '>=', $this->startDate)
            ->where('accounting_documents.created_at', '<', $this->endDate)
            ->groupBy('accounting_documents.entity_id')
            ->get()
        ;
    }

    public function getSaleTeacherShare(): Collection
    {
        return AccountingDocument::query()->selectRaw('lms_products.id, lms_products.title,
        (CASE WHEN users.real_name IS NOT NULL THEN users.real_name ELSE users.display_name END) AS teacher_name,
    SUM(accounting_records.creditor_amount) AS teacher_share')
            ->join('accounting_records', static function ($join): void {
                $join->on('accounting_documents.id', '=', 'accounting_records.document_id')
                    ->where('accounting_records.entity_type', '=', 'users')
                    ->where('accounting_records.account_id', '=', 30)
                ;
            })
            ->join('lms_products', 'lms_products.id', '=', 'accounting_documents.entity_id')
            ->join('users', 'users.id', '=', 'accounting_records.entity_id')
            ->where('accounting_documents.entity_type', 'lms_products')
            ->where('accounting_documents.type', 'sale')
            ->whereNotNull('accounting_documents.paid_at')
            ->whereNull('accounting_documents.deleted_at')
            ->where('accounting_documents.created_at', '>=', $this->startDate)
            ->where('accounting_documents.created_at', '<', $this->endDate)
            ->groupBy(['accounting_documents.entity_id', 'accounting_records.entity_id'])
            ->get()
        ;
    }

    public function makeLabelData(Collection $saleCollection, Collection $studentCollection): Collection
    {
        $data = collect();
        foreach ($saleCollection->sortByDesc('value') as $sale) {
            $saleValue    = $sale->value;
            $studentValue = 0;
            $student      = $studentCollection
                ->where('entity_id', $sale->entity_id)
                ->first()
            ;

            if (null !== $student) {
                $studentValue = $student->value;
            }

            $data->push([
                'id'      => $sale->entity->id,
                'title'   => $sale->entity->title_short,
                'student' => $studentValue,
                'sale'    => $saleValue,
            ]);
        }

        return $data;
    }
}

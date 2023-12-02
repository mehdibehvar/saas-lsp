<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Table;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Support\Collection;

class TeacherCourseSalesChartWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'فروش دوره‌ها')
            ->make('table', 'table', 'لیست');
    }

    public function init()
    {
        $productIds = Product::query()
            ->whereJsonContains('teachers', ['id' => (string) $this->user->id])
            ->orWhereJsonContains('teachers', ['id' => $this->user->id])
            ->get(['id'])->pluck('id')->toArray();

        $saleCollection = $this->getSaleData($productIds);
        $saleLastMonthCollection = $this->getSaleLastMonthData($productIds);
        $studentCollection = $this->getStudentData($productIds);

        $this->data = $this->makeLabelData($saleCollection, $studentCollection, $saleLastMonthCollection);
    }

    public function chart(): Chart
    {
        return (new Chart)
            ->setLabels($this->data->pluck('title')->toArray())
            ->setDataset('فروش دوره‌ها', 'pie', $this->data->pluck('salePercent')->toArray())
            ->setColors(ColorEnum::list())
            ->withLabels()
            ->legendPosition('right');
    }

    public function table(): Table
    {
        $collection = [];
        foreach ($this->data as $item) {
            $collection[] = [
                $item['title'],
                $item['student'],
                nice_price($item['sailLastMonth'], summary: true),
                nice_price($item['sale'], summary: true),
            ];
        }

        return (new Table())
            ->setHead([
                'دوره',
                'دانشجو',
                'ماه اخیر',
                'کل',
            ])
            ->setBody($collection);
    }

    public function getStudentData(array $productIds): Collection
    {
        return Enrollment::selectRaw("id, entity_type, entity_id, COUNT(entity_id) as value")
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_id', $productIds)
            ->with('entity')
            ->groupBy('entity_id')
            ->orderBy('entity_id')
            ->get();
    }

    public function getSaleData(array $productIds): Collection
    {
        return AccountingDocument::selectRaw("id, entity_type, entity_id, SUM(sum_amount) as value")
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_Id', $productIds)
            ->with('entity:id,title')
            ->groupBy('entity_id')
            ->orderBy('entity_id')
            ->get();
    }

    public function getSaleLastMonthData(array $productIds): Collection
    {
        return AccountingDocument::selectRaw("id, entity_type, entity_id, SUM(sum_amount) as value")
            ->where('created_at', '>=', now()->subMonth()->startOfDay())
            ->where('created_at', '<', now()->endOfDay())
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_id', $productIds)
            ->groupBy('entity_id')
            ->orderBy('entity_id')
            ->get();
    }


    public function makeLabelData(Collection $saleCollection, Collection $studentCollection, Collection $saleLastMonthCollection): Collection
    {
        $data = collect();
        $sumSaleTotal = $saleCollection->sum('value');
        foreach ($saleCollection->sortByDesc('value') as $sale) {
            $saleValue = $sale->value;
            if (($student = $studentCollection->where('entity_id', $sale->entity_id)->first())) {
                $studentValue = $student->value;
            }
            if (($saleLastMonth = $saleLastMonthCollection->where('entity_id', $sale->entity_id)->first())) {
                $sailLastMonthValue = $saleLastMonth->value;
            }
            $data->push([
                'id' => $sale->entity->id,
                'title' => $sale->entity->title_short,
                'student' => $studentValue ?? 0,
                'sailLastMonth' => $sailLastMonthValue ?? 0,
                'sale' => $saleValue,
                'salePercent' => round($saleValue / $sumSaleTotal * 100, 1),
            ]);
        }

        return $data;
    }
}
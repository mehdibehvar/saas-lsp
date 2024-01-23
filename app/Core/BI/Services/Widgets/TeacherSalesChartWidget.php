<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\PeriodicWidgetMaker;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Core\User\Entities\User;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TeacherSalesChartWidget extends BaseWidget implements WidgetTabable
{
    public function __construct(Dashboard $dashboard, Widget $widget, Request $request, User $user)
    {
        $this->request = $request->merge(['period' => 'month']);
        parent::__construct($dashboard, $widget, $request, $user);
    }

    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'درآمد ماهانه دوره‌های من')
            ->addButton(
                route('dashboard.screen', ['dashboard' => 'teacher-sale']),
                ColorEnum::Primary,
                'جزئیات درآمد'
            );
    }

    public function init()
    {
        $periodicWidgetMaker = new PeriodicWidgetMaker($this->startDate, $this->endDate, $this->period);

        $this->labels = $periodicWidgetMaker->makeLabels($this->getDisplayFormat());

        $productIds = Product::query()
            ->whereHas('userFaculty',
                fn ($query) => $query->where('user_id', $this->user->id)
                    ->where('lms_product_faculty.type', FacultyType::Teacher)
            )
            ->get(['id'])->pluck('id')->toArray();

        $this->sales = $periodicWidgetMaker->makeData($this->getSaleData());
        $this->students = $periodicWidgetMaker->makeData($this->getStudentData($productIds));
    }

    public function chart(): Chart
    {
        return (new Chart)
            ->setLabels($this->labels)
            ->setDataset('درآمد', 'column', $this->sales, ColorEnum::Success)
            ->setDataset('دانشجو', 'line', $this->students, ColorEnum::Secondary)
            ->withToolbar();
    }

    public function getSaleData(): Collection
    {
        return AccountingRecord::query()
            ->selectRaw("SUM(creditor_amount) as value, {$this->getPeriodDateFormat()} as date")
            ->where('created_at', '>=', $this->startDate)
            ->where('created_at', '<', $this->endDate)
            ->where('entity_type', 'users')
            ->where('entity_id', $this->user->id)
            ->where('account_id', 30)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function getStudentData(array $productIds): Collection
    {
        return Enrollment::query()
            ->selectRaw("COUNT(id) as value, {$this->getPeriodDateFormat()} as date")
            ->where('created_at', '>=', $this->startDate)
            ->where('created_at', '<', $this->endDate)
            ->where('entity_type', 'lms_products')
            ->whereIn('entity_id', $productIds)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
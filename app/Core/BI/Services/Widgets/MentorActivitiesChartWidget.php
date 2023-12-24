<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\PeriodicWidgetMaker;
use App\Core\BI\Services\Types\Chart;
use App\Core\BI\Services\Types\Structure;
use App\Modules\Support\Entities\Reply;
use Illuminate\Support\Collection;

class MentorActivitiesChartWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
        return (new Structure($this))
            ->make('chart', 'chart', 'فعالیت زمانی شما');
    }

    public function chart(): Chart
    {
        $periodicWidgetMaker = new PeriodicWidgetMaker($this->startDate, $this->endDate, $this->period);
        $labels = $periodicWidgetMaker->makeLabels($this->getDisplayFormat());

        $replyActivity = $this->getReplyActivityData();

        $xpData = $this->transformXPData($periodicWidgetMaker->getPeriods(), $replyActivity);

        return (new Chart)
            ->setLabels($labels)
            ->setDataset('پاسخ', 'scatter', $xpData, ColorEnum::Primary)
            ->showYaxis()
            ->yaxisMinMax(0, 24)
            ->isGridY()
            ->isGridX()
            ->withToolbar()
            ->tooltipWithoutShared();
    }

    private function getReplyActivityData(): Collection
    {
        return Reply::selectRaw("date_format(created_at,'%Y-%m-%d %H') as date")
            ->where('replier_id', $this->user->id)
            ->where('created_at', '>=', $this->startDate)
            ->where('created_at', '<', $this->endDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    private function transformXPData(Collection $periods, Collection $replyActivity): array
    {
        $groupedDates = $replyActivity->pluck('date')->groupBy(function ($date) {
            return substr($date, 0, 10);
        });

        $data = [];
        foreach ($periods as $index => $period) {
            if ($date = $groupedDates->get($period['georgian_date'])) {
                foreach ($date as $item) {
                    $data[] = [
                        $index + 1,
                        str($item)->after(' ')->toInteger()
                    ];
                }
            }
        }

        return $data;
    }
}
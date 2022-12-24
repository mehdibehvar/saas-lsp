<?php

namespace Modules\BPM\Services\ReportGenerator\Charts;

use App\Utilities\Lang;
use Modules\BPM\Services\ReportGenerator\Chart;

class Bar extends Chart
{
    private array $chartData = [];

    public function chartData(): array
    {
        $this->chartData = $this->reportData->buildData();

        dd( $this->reportData->labels());
        return $data;
    }

    public function labels(): array
    {
        $labels = [];
        foreach ($this->chartData as $data) {
            $labels[] = Lang::toPersian(verta($data['date'])->format($this->reportData->valueGroupingAsPersianDateFormat()));
        }

        return $labels;
    }
}

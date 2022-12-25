<?php

namespace Modules\BPM\Services\ReportGenerator\Charts;

use App\Utilities\Lang;
use Modules\BPM\Services\ReportGenerator\Chart;

class Bar extends Chart
{
    public function chartData(): array
    {
        $chartData = $this->reportData->buildData();

        dd($chartData);
    }
}

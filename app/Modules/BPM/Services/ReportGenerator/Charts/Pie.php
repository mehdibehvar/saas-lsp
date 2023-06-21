<?php

namespace App\Modules\BPM\Services\ReportGenerator\Charts;

use App\Modules\BPM\Services\ReportGenerator\Chart;

class Pie extends Chart
{
    public function build(): array
    {
        return $this->reportData->buildData();
    }
}

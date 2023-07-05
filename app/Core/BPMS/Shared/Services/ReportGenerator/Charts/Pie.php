<?php

namespace App\Core\BPMS\Shared\Services\ReportGenerator\Charts;

use App\Core\BPMS\Shared\Services\ReportGenerator\Chart;

class Pie extends Chart
{
    public function build(): array
    {
        return $this->reportData->buildData();
    }
}

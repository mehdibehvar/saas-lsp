<?php

namespace Modules\BPM\Services\ReportGenerator\Charts;

use Modules\BPM\Services\ReportGenerator\Chart;

class Pie extends Chart
{
    public function build(): array
    {
        return $this->reportData->buildData();
    }
}

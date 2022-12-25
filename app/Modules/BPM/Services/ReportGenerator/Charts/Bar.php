<?php

namespace Modules\BPM\Services\ReportGenerator\Charts;

use Modules\BPM\Services\ReportGenerator\Chart;

class Bar extends Chart
{

    public function build(): array
    {
        return $this->reportData->buildData();
    }
}

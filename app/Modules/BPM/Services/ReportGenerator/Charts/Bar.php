<?php

namespace Modules\BPM\Services\ReportGenerator\Charts;

use Modules\BPM\Services\ReportGenerator\Chart;

class Bar extends Chart
{
    public function chartData()
    {
        $data = $this->reportData->buildData();

        return $data->toArray();
    }

    public function labels()
    {
        // TODO: Implement labels() method.
    }
}

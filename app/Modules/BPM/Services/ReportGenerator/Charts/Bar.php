<?php

namespace Modules\BPM\Services\ReportGenerator\Charts;

use Modules\BPM\Services\ReportGenerator\Chart;

class Bar extends Chart
{

    public function build(): array
    {
        $data = $this->reportData->buildData();
        $data['colors'] = $data['colors'][rand(0, count($data['colors']) - 1)];

        return $data;
    }
}

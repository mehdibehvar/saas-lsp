<?php

namespace App\Modules\BPM\Services\ReportGenerator\Charts;

use App\Modules\BPM\Services\ReportGenerator\Chart;

class Bar extends Chart
{

    public function build(): array
    {
        $data = $this->reportData->buildData();
        $data['bar']['colors'] = $data['bar']['colors'][rand(0, count($data['bar']['colors']) - 1)];

        return $data;
    }
}

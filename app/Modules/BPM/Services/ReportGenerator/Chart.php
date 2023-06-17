<?php

namespace App\Modules\BPM\Services\ReportGenerator;

abstract class Chart
{
    protected ReportData $reportData;

    public static function reportData(array $reportData): self
    {
        $chart = new static();
        $chart->reportData = new ReportData($reportData);

        return $chart;
    }

    abstract public function build(): array;
}

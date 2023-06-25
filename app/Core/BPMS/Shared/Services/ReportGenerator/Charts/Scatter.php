<?php

namespace App\Core\BPMS\Shared\Services\ReportGenerator\Charts;

use App\Core\BPMS\Shared\Services\ReportGenerator\Chart;

class Scatter extends Chart
{
    public function build(): array
    {
        $data = $this->reportData->buildData();

        $data['scatter']['data'] = $this->convertDefaultDataStructureToScatter($data);

        return $data;
    }

    private function convertDefaultDataStructureToScatter(array $data): array
    {
        $chartData = $data['scatter']['data'];
        $chartDataCount = count($chartData);
        $scatterData = [];
        $leftPointer = 0;
        $step = 2;
        for ($i = 0; $i <= $leftPointer; $i++) {
            $scatterData[] = array_slice($chartData, $leftPointer, $step);
            $leftPointer += 2;

            if ($leftPointer >= $chartDataCount) {
                break;
            }
        }


        return $scatterData;
    }
}

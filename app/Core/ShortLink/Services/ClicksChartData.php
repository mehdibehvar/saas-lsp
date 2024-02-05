<?php

namespace App\Core\ShortLink\Services;

class ClicksChartData
{
    public function __construct(
        private readonly array $stats
    ) {
    }

    public function normalizeData(): array
    {
        $clicksChart = [];
        $clicksChart['count'] = count($this->stats['data']['clicks']);
        foreach (array_reverse($this->stats['data']['clicks']) as $stat) {
            $clicksChart['series'][] = $stat['count'];
            $clicksChart['categories'][] = verta($stat['value'])->format('%d %B');
        }

        return $clicksChart;
    }
}

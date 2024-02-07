<?php

namespace App\Core\ShortLink\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;

class ShortLinkStatsTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $clicksChart          = [];
        $clicksChart['count'] = count($this->resource->data['clicks']);
        foreach (array_reverse($this->resource->data['clicks']) as $stat) {
            $clicksChart['series'][]     = $stat['count'];
            $clicksChart['categories'][] = verta($stat['value'])->format('%d %B');
        }

        return $clicksChart;
    }
}

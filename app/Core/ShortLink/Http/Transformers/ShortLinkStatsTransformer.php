<?php

namespace App\Core\ShortLink\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;

class ShortLinkStatsTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $clicks = collect($this->resource->data['clicks'])
        ->sortBy('value')
        ->map(function ($stat) {
            return [
                'count'     => $stat['count'],
                'formatted' => verta($stat['value'])->format('%d %B'),
            ];
        });

        return [
            'count'      => $clicks->count(),
            'series'     => $clicks->pluck('count')->toArray(),
            'categories' => $clicks->pluck('formatted')->toArray(),
        ];
    }
}

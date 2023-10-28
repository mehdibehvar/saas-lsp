<?php

namespace App\Core\ShortLink\Services\LinkShortener\DTOs;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Carbon;

class StatisticsParams implements Arrayable
{
    public function __construct(
        public Carbon $start,
        public Carbon $end
    )
    {
    }

    public function toArray(): array
    {
        return [
            'from' => $this->start->format('Y-m-d H:i:s'),
            'to' => $this->end->format('Y-m-d H:i:s'),
        ];
    }
}

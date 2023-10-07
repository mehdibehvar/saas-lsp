<?php

namespace App\Core\BPMS\TaskDispatcherService;

use Illuminate\Support\Carbon;

class DateRange
{
    public function __construct(
        public Carbon $start,
        public Carbon $end
    )
    {
    }

    public function toArray()
    {
        return [$this->start, $this->end];
    }
}

<?php

namespace App\Modules\BPM\Enums;

enum ChartType: string
{
    case Pie = 'pie';
    case Scatter = 'scatter';
    case Bar = 'bar';
}

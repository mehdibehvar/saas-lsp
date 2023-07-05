<?php

namespace App\Core\BPMS\Shared\Enums;

enum ChartType: string
{
    case Pie = 'pie';
    case Scatter = 'scatter';
    case Bar = 'bar';
}

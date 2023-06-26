<?php

namespace App\Core\BPMS\Shared\Enums;

enum ReportType: string
{
    case Bar = 'bar';
    case Line = 'line';
    case Scatter = 'scatter';
    case Table = 'table';
}

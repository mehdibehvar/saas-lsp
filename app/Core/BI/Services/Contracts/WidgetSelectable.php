<?php

namespace App\Core\BI\Services\Contracts;

use App\Core\BI\Services\Types\SelectFilter;

interface WidgetSelectable
{
    public function selectOption(): SelectFilter;
}
<?php

namespace App\Contracts;

use App\Collections\StatsCollection;

interface StatsModuleInterface
{
     public function getStats(): StatsCollection;
}

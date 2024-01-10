<?php

namespace App\Core\AutoAction\Contracts;

use App\Models\BaseModel;
use App\Core\General\Contracts\Events\BusinessEvent;

interface Action
{
    public function handle(BusinessEvent $event, ?BaseModel $actionEntity = null);
}

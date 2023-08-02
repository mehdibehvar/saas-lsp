<?php

namespace App\Core\AutoAction\Contracts;

use App\Core\General\Contracts\Events\BusinessEvent;
use Illuminate\Database\Eloquent\Model;

interface Action
{
    public function handle(BusinessEvent $event, ?Model $actionEntity = null);
}

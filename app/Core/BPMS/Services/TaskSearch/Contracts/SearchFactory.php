<?php

namespace App\Core\BPMS\Services\TaskSearch\Contracts;

use App\Core\BPMS\Services\TaskSearch\HandlerMap;

interface SearchFactory
{
    public function createHandler(HandlerMap $type): SearchHandler;
}

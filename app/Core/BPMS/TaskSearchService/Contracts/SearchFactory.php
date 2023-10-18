<?php

namespace App\Core\BPMS\TaskSearchService\Contracts;

use App\Core\BPMS\TaskSearchService\HandlerMap;

interface SearchFactory
{
    public function createHandler(HandlerMap $type): SearchHandler;
}

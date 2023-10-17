<?php

namespace App\Core\BPMS\TaskSearchService;

use App\Core\BPMS\TaskSearchService\Contracts\SearchFactory as SearchFactoryInterface;
use App\Core\BPMS\TaskSearchService\Contracts\SearchHandler;

class SearchFactory implements SearchFactoryInterface
{
    public function createHandler(HandlerMap $name): SearchHandler
    {
        $handler = $name->getClass();

        return resolve($handler);
    }
}

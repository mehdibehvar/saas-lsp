<?php

namespace App\Core\BPMS\Services\TaskSearch;

use App\Core\BPMS\Services\TaskSearch\Contracts\SearchFactory as SearchFactoryInterface;
use App\Core\BPMS\Services\TaskSearch\Contracts\SearchHandler;

class SearchFactory implements SearchFactoryInterface
{
    public function createHandler(HandlerMap $name): SearchHandler
    {
        $handler = $name->getClass();

        return resolve($handler);
    }
}

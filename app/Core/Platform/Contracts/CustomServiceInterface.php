<?php

namespace App\Core\Platform\Contracts;

interface CustomServiceInterface
{
    /**
     * Handle the custom logic.
     *
     * @param array $params
     * @return array
     */
    public function handle(array $params): array;
}

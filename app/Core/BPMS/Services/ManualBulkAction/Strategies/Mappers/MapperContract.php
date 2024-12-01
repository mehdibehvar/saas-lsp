<?php

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies\Mappers;

use App\Core\BPMS\DTOs\ManualBulkActionDTO;

interface MapperContract
{
    public function getDTO(array $filters): ManualBulkActionDTO;
}
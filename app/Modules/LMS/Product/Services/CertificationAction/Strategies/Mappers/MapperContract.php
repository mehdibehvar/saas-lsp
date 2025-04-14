<?php

namespace App\Modules\LMS\Product\Services\CertificationAction\Strategies\Mappers;

use App\Modules\LMS\Product\DTOs\CertificationActionDTO;

interface MapperContract
{
    public function getDTO(array $filters): CertificationActionDTO;
}
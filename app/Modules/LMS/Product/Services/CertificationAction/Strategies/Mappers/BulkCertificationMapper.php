<?php

namespace App\Modules\LMS\Product\Services\CertificationAction\Strategies\Mappers;

use App\Modules\LMS\Product\DTOs\CertificationActionDTO;
use App\Modules\LMS\Product\Enums\CertificationLevel;
use App\Modules\LMS\Product\Enums\CertificationType;

class BulkCertificationMapper implements MapperContract
{
    public function getDTO(array $filters): CertificationActionDTO
    {
        return new CertificationActionDTO(
            type: CertificationType::tryFrom($filters['type']),
            level: CertificationLevel::tryFrom($filters['level']),
            durationHours: $filters['duration_hours'],
            productId: $filters['product_id'],
        );
    }
}
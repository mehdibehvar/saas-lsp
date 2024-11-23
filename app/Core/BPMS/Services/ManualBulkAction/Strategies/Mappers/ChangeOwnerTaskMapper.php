<?php

namespace App\Core\BPMS\Services\ManualBulkAction\Strategies\Mappers;

use App\Core\BPMS\DTOs\ManualBulkActionDTO;

class ChangeOwnerTaskMapper implements MapperContract
{
    public function getDTO(array $filters): ManualBulkActionDTO
    {
        return new ManualBulkActionDTO(
            workflowId: (int) $filters['workflow_id'],
            statesId: $filters['states_id'],
            column: $filters['column'] ?? [],
            entitiesType: $filters['entities_type'],
            entitiesId: $filters['entities_id'],
            ownersId: $filters['owners_id'] ?? [],
            followupStartDate: $filters['followup_start_date'],
            followupEndDate: $filters['followup_end_date'],
            ownerIdNotNull: true
        );
    }
}
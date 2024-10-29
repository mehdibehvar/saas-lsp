<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\DTOs;

class ManualBulkActionDTO
{
    public int $workflowId;
    public array $statesId;
    public array $column;
    public array $entitiesType;
    public array $entitiesId;
    public array $ownersId;
    public ?string $followupStartDate;
    public ?string $followupEndDate;

    public static function fromArray(array $filters): self
    {
        $object = new self();
        $object->workflowId = (int) $filters['workflow_id'];
        $object->statesId = $filters['states_id'];
        $object->column = $filters['column'] ?? [];
        $object->entitiesType = $filters['entities_type'];
        $object->entitiesId = $filters['entities_id'];
        $object->ownersId = $filters['owners_id'] ?? [];
        $object->followupStartDate = $filters['followup_start_date'];
        $object->followupEndDate = $filters['followup_end_date'];

        return $object;
    }
}

<?php

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowVariablesType;

class VariableDTO
{
    public ?int $stateId = null;
    public ?string $description = null;
    public ?array $payload = null;
    public bool $displayInClientForm = false;
    public bool $isKey = false;
    public ?string $validation = null;
    public function __construct(
        public Workflow $workflow,
        public WorkflowVariablesType $type,
        public string $nameFa,
        public string $nameEn,
    ) {
    }
}

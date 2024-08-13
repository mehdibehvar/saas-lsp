<?php

namespace App\Core\BPMS\DTOs;

use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;

class WorkflowDTO
{
    public ?int $workflowManager = null;
    public ?int $maxDuration = null;
    public ?array $allowedInitiators = null;
    public bool $isDefault = false;
    public bool $preventDuplicates = false;
    public bool $mergeFinalsInOneColumn = false;
    public bool $fixCallConflict = false;
    public string $welcomeMessage = '';

    public function __construct(
        public readonly User $creator,
        public readonly WorkflowType $type,
        public readonly string $nameEn,
        public readonly string $nameFa
    ) {
    }
}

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

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\WorkflowVariablesType;

class VariableDTO
{
    public ?int $stateId = null;

    public ?string $description = null;

    public ?array $payload = null;

    public bool $displayInClientForm = false;

    public bool $isKey = false;

    //TODO: validation is not nullable in DB and here must be a string
    // but in the mapper, it is nullable
    // so we need to fix the mapper
    // and also in the entity
    // And check how can make it stronger and more readable
    // For example, we can use a class for validation
    // or we can use a regex for validation
    // or we can use a custom validation class
    // or we can use a custom DTO or Enum or ....
    public ?string $validation = null;

    public function __construct(
        public Workflow $workflow,
        public WorkflowVariablesType $type,
        public string $nameFa,
        public string $nameEn,
    ) {
    }
}

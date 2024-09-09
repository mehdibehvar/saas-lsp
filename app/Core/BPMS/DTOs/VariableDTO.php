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

    public ?string $validation = null;

    public function __construct(
        public Workflow $workflow,
        public WorkflowVariablesType $type,
        public string $nameFa,
        public string $nameEn,
    ) {
    }
}

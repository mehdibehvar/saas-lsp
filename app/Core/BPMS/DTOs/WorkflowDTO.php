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

use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Entities\User;

class WorkflowDTO
{
    public ?int $workflowManager = null;

    public ?int $maxDuration = null;

    public ?array $allowedInitiators = null;

    public bool $isDefault = false;

    public bool $preventDuplicates = false;

    public bool $mergeFinalColumns = false;

    public bool $fixCallConflict = false;

    public string $welcomeMessage = '';

    public function __construct(
        public readonly User $creator,
        public readonly WorkflowType $type,
        public readonly string $nameEn,
        public readonly string $nameFa,
    ) {
    }
}

<?php

declare(strict_types=1);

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
use App\Core\BPMS\Enums\DelayedActionType;
use App\Core\BPMS\Enums\StatePosition;

class StateDTO
{
    public array $payload = [];

    public string $docs = '';

    public int $maxDelayed = 0;

    public bool $isActive = false;

    public ?DelayedActionType $delayedActionType = null;

    public function __construct(
        public Workflow      $workflow,
        public string        $nameFa,
        public string        $nameEn,
        public StatePosition $position,
        public int           $maxDuration,
        public array         $allowedOwners,
        public int           $order,
    ) {
    }
}

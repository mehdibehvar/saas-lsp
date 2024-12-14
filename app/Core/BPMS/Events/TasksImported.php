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

namespace App\Core\BPMS\Events;

use App\Core\BPMS\Services\TaskImporter\TaskImporterResponse;
use App\Core\General\Contracts\Events\BroadcastEvent;
use App\Core\General\Enums\EventType;

class TasksImported implements BroadcastEvent
{
    public function __construct(
        public readonly TaskImporterResponse $importerResponse,
    ) {
    }

    public static function entityVarName(): string
    {
        return 'task';
    }

    public function eventType(): EventType
    {
        return EventType::IMPORT;
    }

    public function broadcastData(): array
    {
        return [
            'count' => $this->importerResponse->storedCount,
            'callCenterName' => $this->importerResponse->createdBy->full_name,
            'date' => now(),
        ];
    }
}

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

namespace App\Core\BPMS\Mappers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Services\TaskImporter\TaskImporterDTO;
use App\Core\General\Utilities\OrNull;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;

class ImporterMapper
{
    public static function requestMap(
        Request $request,
        User $currentUser,
        Workflow $workflow,
        array $rows
    ): TaskImporterDTO {
        list($entityType, $entityId) = explode(',', $request->get('related_product'));

        return new TaskImporterDTO(
            currentUser       : $currentUser,
            workflow          : $workflow,
            records           : $rows,
            availableOwnerIds : $request->get('owners'),
            dispatcherDuration: OrNull::intOrNull($request->get('dispatcher_duration')),
            entityType        : $entityType,
            entityId          : (int) $entityId,
            pinned            : $request->filled('pinned'),
        );
    }
}

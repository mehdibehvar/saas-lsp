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

namespace App\Core\BPMS\Services\TaskManager;

use App\Core\BPMS\Services\TaskImporter\TaskImporterDTO;
use App\Core\BPMS\Services\TaskImporter\TaskImporterState;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Support\Carbon;

class TaskManager
{
    private const DISTRIBUTED_TASKS_MESSAGE = '%d تسک توزیع گردید.';

    private const STORED_TASKS_MESSAGE = '%d تسک ذخیره شد.';

    private const DUPLICATED_TASKS_MESSAGE = '%d تسک تکراری بود. شناسه ها: %s';

    private const INVALID_TASKS_MESSAGE = '%d تسک حاوی اطلاعات اشتباه بود. شناسه ها: %s';

    private const FAILED_TASKS_MESSAGE = '%d تسک ذخیره نشد. شناسه ها: %s';

    public function __construct(
        private readonly Carbon $carbon
    ) {
    }

    public function buildTaskImporterDTO(EntityValidator $validator, array $rows): TaskImporterDTO
    {
        return (new TaskImporterDTO($rows))
            ->setDispatcherDuration($validator->get('dispatcher_duration'))
            ->setAvailableOwnerIds($validator->get('owners'))
            ->setEntityType($validator->get('entity_type'))
            ->setEntityId($validator->get('entity_id'))
        ;
    }

    public function generateImportMessages(TaskImporterState $importerState): array
    {
        $messages = [
            sprintf(self::DISTRIBUTED_TASKS_MESSAGE, $importerState->getDispatchedTasksCount()),
            sprintf(self::STORED_TASKS_MESSAGE, $importerState->getStoredTasksCount()),
        ];

        if ($importerState->getDuplicatedTasksCount() > 0) {
            $messages[] = sprintf(
                self::DUPLICATED_TASKS_MESSAGE,
                $importerState->getDuplicatedTasksCount(),
                $importerState->getImplodedDuplicatedTasksIds()
            );
        }
        if ($importerState->getInvalidTasksCount()) {
            $messages[] = sprintf(
                self::INVALID_TASKS_MESSAGE,
                $importerState->getInvalidTasksCount(),
                $importerState->getImplodedFailedTasksIds()
            );
        }
        if ($importerState->getFailedTasksCount()) {
            $messages[] = sprintf(
                self::FAILED_TASKS_MESSAGE,
                $importerState->getFailedTasksCount(),
                $importerState->getImplodedFailedTasksIds()
            );
        }

        return $messages;
    }
}

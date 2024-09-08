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

namespace App\Core\BPMS\Http\Controllers;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Http\Requests\ImportTasksRequest;
use App\Core\BPMS\Mappers\ImporterMapper;
use App\Core\BPMS\Services\TaskImporter\TaskImporter;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Spatie\SimpleExcel\SimpleExcelReader;

class TaskImporterController
{
    public function import(Workflow $workflow, ImportTasksRequest $request)
    {
        $user = Auth::user();
        $rows = SimpleExcelReader::create($request->get('excel')->getRealPath(), 'xlsx')
            ->getRows()
            ->all()
        ;

        $taskImporterDto = ImporterMapper::requestMap($request, $workflow, $rows);

        /** @var TaskImporter $taskImporter */
        $taskImporter = resolve(TaskImporter::class, [
            'importerDTO' => $taskImporterDto,
            'currentUser' => $user,
        ]);
        $importerState = $taskImporter->handle();

        return JsonResponse::success(
            implode('<br />', $importerState->getMessages())
        );
    }
}

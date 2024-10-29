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

namespace App\Core\BPMS\Http\Controllers\API\V3\Admin;

use App\Core\BPMS\Repositories\ManualBulkActionRepository;
use App\Core\BPMS\Services\ManualBulkAction\ManualBulkActionManager;
use App\Http\Controllers\BaseAdminAPIController;
use App\Transformers\BaseTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManualBulkActionController extends BaseAdminAPIController
{
    public function __construct(
        ManualBulkActionRepository $repository,
        BaseTransformer $transformer,
        private ManualBulkActionManager $bulkActionManager,
    ) {
        parent::__construct($repository, $transformer);
    }

    public function count(Request $request): JsonResponse
    {
        $count = $this->bulkActionManager
            ->strategy($request->action)
            ->validate($request)
            ->count($request)
        ;

        return $this->response->success([
            'count' => $count,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $manualBulkAction = $this->bulkActionManager
            ->strategy($request->action)
            ->validate($request)
            ->action($request)
        ;

        return $this->response->success([
            'count' => $manualBulkAction->record_count,
        ]);
    }
}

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

use App\Core\BPMS\Enums\ManualBulkAction as ManualBulkActionEnum;
use App\Core\BPMS\Http\Requests\V3\Admin\ManualBulkActionRequest;
use App\Core\BPMS\Repositories\ManualBulkActionRepository;
use App\Core\BPMS\Services\ManualBulkAction\ManualBulkActionManager;
use App\Http\Controllers\BaseAdminAPIController;
use App\Transformers\BaseTransformer;
use Illuminate\Http\JsonResponse;

class ManualBulkActionController extends BaseAdminAPIController
{
    public function __construct(
        ManualBulkActionRepository $repository,
        BaseTransformer $transformer,
    ) {
        parent::__construct($repository, $transformer);
    }

    public function count(ManualBulkActionRequest $request): JsonResponse
    {
        $count = resolve(ManualBulkActionManager::class, ['actionName' => $request->action])
            ->count($request->validated())
        ;

        return $this->response->success([
            'count' => $count,
        ]);
    }

    public function store(ManualBulkActionRequest $request): JsonResponse
    {
        $manualBulkAction = resolve(ManualBulkActionManager::class, ['actionName' => $request->action])
            ->action(ManualBulkActionEnum::fromName($request->action), $request->validated())
        ;

        return $this->response->success([
            'count' => $manualBulkAction->record_count,
        ]);
    }
}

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

namespace App\Modules\LMS\Product\Http\Controllers\API\V3\Admin;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\CertificationTemplateStoreRequest;
use App\Modules\LMS\Product\Http\Requests\V3\Admin\CertificationTemplateUpdateRequest;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\CertificationTemplateTransformer;
use App\Modules\LMS\Product\Repositories\CertificationTemplateRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CertificationTemplateController extends BaseAdminAPIController
{
    public function __construct(
        CertificationTemplateRepository $repository,
        CertificationTemplateTransformer $transformer,
        private MediaService $mediaService
    ) {
        parent::__construct($repository, $transformer);
    }

    public function store(CertificationTemplateStoreRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $model = $this->repository->create(
                $request->validated() + [
                    'creator_id' => Auth::id(),
                ]
            );

            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $request->unique_id,
                entityId: $model->id,
                entityType: $model->getMorphClass()
            ));
            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, CertificationTemplateUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}

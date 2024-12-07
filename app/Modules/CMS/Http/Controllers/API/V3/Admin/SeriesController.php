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

namespace App\Modules\CMS\Http\Controllers\API\V3\Admin;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\CMS\Http\Requests\V3\Admin\SeriesStoreRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\SeriesUpdateRequest;
use App\Modules\CMS\Http\Transformers\V3\Admin\SeriesTransformer;
use App\Modules\CMS\Repositories\SeriesRepository;
use Illuminate\Http\JsonResponse;

class SeriesController extends BaseAdminAPIController
{
    /**
     * Initialize the Series controller with required dependencies.
     *
     * @param SeriesRepository  $repository   Repository for series operations
     * @param SeriesTransformer $transformer  Transformer for series data
     * @param MediaService      $mediaService Service for handling media operations
     */
    public function __construct(
        SeriesRepository $repository,
        SeriesTransformer $transformer,
        private readonly MediaService $mediaService
    ) {
        parent::__construct($repository, $transformer);
    }

    /**
     * Create a new series with optional media attachment.
     *
     * This endpoint handles the creation of a new series and optionally associates
     * media with it if a unique_id is provided. The series data is validated through
     * SeriesStoreRequest and the created_by field is automatically set to the
     * authenticated user's ID.
     *
     * @param SeriesStoreRequest $request The validated request containing series data
     *
     * @return JsonResponse Returns the transformed series data on success
     */
    public function store(SeriesStoreRequest $request): JsonResponse
    {
        $data               = $request->validated();
        $data['created_by'] = auth()->id();
        $model              = $this->repository->create($data);
        if ($data['unique_id']) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $data['unique_id'],
                entityId: $model->getKey(),
                entityType: $model->getMorphClass(),
            ));
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    /**
     * Update an existing series by its ID.
     *
     * This endpoint processes updates to an existing series. The request data
     * is validated through SeriesUpdateRequest, ensuring all updates meet
     * the required criteria.
     *
     * @param int                 $id      The ID of the series to update
     * @param SeriesUpdateRequest $request The validated request containing update data
     *
     * @return JsonResponse Returns the transformed updated series data
     */
    public function update(int $id, SeriesUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    /**
     * Soft delete a series by its ID.
     *
     * This endpoint handles the soft deletion of a series. It performs several checks:
     * 1. Verifies that the series exists
     * 2. Ensures the series hasn't already been deleted
     * 3. Performs the soft delete operation
     *
     * @param int $id The ID of the series to delete
     *
     * @return JsonResponse Returns success response or error if series not found/already deleted
     */
    public function delete(int $id): JsonResponse
    {
        $model = $this->repository->find($id);

        if (!$model) {
            return $this->response->notFound();
        }

        if ($model->trashed()) {
            return $this->response->error([
                'message' => 'این سری قبلا حذف شده است',
            ], 422);
        }

        $this->repository->delete($id);

        return $this->response->success();
    }
}

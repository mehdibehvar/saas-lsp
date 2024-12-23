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
use App\Modules\CMS\Entities\PostsSeries;
use App\Modules\CMS\Http\Requests\V3\Admin\AddPostToSeriesRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\RemovePostFromSeriesRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\SeriesStoreRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\SeriesUpdateRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\UpdateSeriesOrderRequest;
use App\Modules\CMS\Http\Transformers\V3\Admin\SeriesTransformer;
use App\Modules\CMS\Repositories\PostsSeriesRepository;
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
        private readonly MediaService $mediaService,
        private readonly PostsSeriesRepository $postsSeriesRepository,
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
        if (!empty($data['unique_id'])) {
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
        $model = $this->repository->findOrFail($id);

        if ($model->trashed()) {
            return $this->response->failed('سری قبلا حذف شده است');
        }

        $this->repository->delete($id);

        return $this->response->success();
    }

    /**
     * Add a post to a series.
     *
     * This endpoint handles adding a post to a series. It validates the request,
     * checks if the post is already in the series, and creates a new PostsSeries
     * record.
     *
     * @param AddPostToSeriesRequest $request The validated request containing post and series IDs
     *
     * @return JsonResponse Returns success or error response
     *
     * @author Behnam Moradi
     */
    public function addPost(AddPostToSeriesRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Check if the post is already in the series
        $isInSeries = $this->postsSeriesRepository->findWhere([
            'post_id'   => $validated['post_id'],
            'series_id' => $validated['series_id'],
        ]);

        if ($isInSeries->count() > 0) {
            return $this->response->failed('پست قبلاً به این سری اضافه شده است.', 409);
        }

        // Retrieve the last order number using existing repository methods
        $orderNumber = $this->postsSeriesRepository->findWhere([
            'series_id' => $validated['series_id'],
        ])->max('order') + 1;

        // Add the post to the series
        $this->postsSeriesRepository->create([
            'post_id'   => $validated['post_id'],
            'series_id' => $validated['series_id'],
            'order'     => $orderNumber,
        ]);

        return $this->response->success(['پست با موفقیت به سری اضافه شد.']);
    }

    /**
     * Remove a post from a series.
     *
     * This endpoint handles removing a post from a series. It validates the request,
     * checks if the post is in the series, deletes the PostsSeries record, and
     * adjusts the order of subsequent posts.
     *
     * @param RemovePostFromSeriesRequest $request The validated request containing post and series IDs
     *
     * @return JsonResponse Returns success or error response
     *
     * @author Behnam Moradi
     */
    public function removePost(RemovePostFromSeriesRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Check if the post is already in the series
        $postSeries = $this->postsSeriesRepository->findWhere([
            'post_id'   => $validated['post_id'],
            'series_id' => $validated['series_id'],
        ])->first();

        if (0 === $postSeries->count()) {
            return $this->response->failed('پست قبلا از سری حذف شده است.', 409);
        }
        // Remove the post from the series
        $this->postsSeriesRepository->delete($postSeries->id);

        // Decrement the order of subsequent posts
        $this->postsSeriesRepository->decrementOrderAbove($validated['series_id'], $postSeries->order);

        return $this->response->success(['پست با موفقیت از سری حذف شد.']);
    }

    /**
     * Update the order of a series.
     *
     * This endpoint handles updating the order of a specified series.
     * It validates the request, checks for the existence of both the post and series,
     * and updates the order.
     *
     * @param UpdateSeriesOrderRequest $request The validated request containing post and series IDs and order
     *
     * @return JsonResponse Returns success or error response
     *
     * @author Behnam Moradi
     */
    public function updateOrder(UpdateSeriesOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $postSeries = $this->postsSeriesRepository->findWhere([
            'post_id'   => $validated['post_id'],
            'series_id' => $validated['series_id'],
        ]);

        if (0 === $postSeries->count()) {
            return $this->response->failed('پست یا سری وجود ندارد.', 404);
        }

        $currentOrder = $postSeries->order;
        $newOrder     = $validated['order'];

        if ($currentOrder !== $newOrder) {
            if ($currentOrder < $newOrder) {
                // Decrease order of posts between currentOrder and newOrder
                $this->postsSeriesRepository->decreaseOrderBetween($currentOrder, $newOrder, $validated['series_id']);
            } else {
                // Increase order of posts between newOrder and currentOrder
                $this->postsSeriesRepository->increaseOrderBetween($newOrder, $currentOrder, $validated['series_id']);
            }
        }

        $this->postsSeriesRepository->update([
            'order' => $newOrder,
        ], $postSeries->id);

        return $this->response->success(['سری با موفقیت به روز رسانی شد.']);
    }
}

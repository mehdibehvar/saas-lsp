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

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\CMS\Http\Requests\V3\Admin\PostsSeriesStoreRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\PostsSeriesUpdateRequest;
use App\Modules\CMS\Http\Transformers\V3\Admin\PostsSeriesTransformer;
use App\Modules\CMS\Repositories\PostsSeriesRepository;
use Illuminate\Http\JsonResponse;

class PostsSeriesController extends BaseAdminAPIController
{
    /**
     * Initialize the PostsSeries controller with required dependencies.
     *
     * @param PostsSeriesRepository  $repository  Repository for series operations
     * @param PostsSeriesTransformer $transformer Transformer for series data
     *
     * @author Behnam Moradi
     */
    public function __construct(
        PostsSeriesRepository $repository,
        PostsSeriesTransformer $transformer,
    ) {
        parent::__construct($repository, $transformer);
    }

    /**
     * Add a post to a series.
     *
     * This endpoint handles adding a post to a series. It validates the request,
     * checks if the post is already in the series, and creates a new PostsSeries
     * record.
     *
     * @param PostsSeriesStoreRequest $request The validated request containing post and series IDs
     *
     * @return JsonResponse Returns success or error response
     *
     * @author Behnam Moradi
     */
    public function store(PostsSeriesStoreRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Check if the post is already in the series
        $isInSeries = $this->repository->findWhere([
            'post_id'   => $validated['post_id'],
            'series_id' => $validated['series_id'],
        ]);

        if ($isInSeries->count() > 0) {
            return $this->response->failed('پست قبلاً به این سری اضافه شده است.', 409);
        }

        // Retrieve the last order number using existing repository methods
        $orderNumber = $this->repository->findWhere([
            'series_id' => $validated['series_id'],
        ])->max('order') + 1;

        // Add the post to the series
        $this->repository->create([
            'post_id'   => $validated['post_id'],
            'series_id' => $validated['series_id'],
            'order'     => $orderNumber,
        ]);

        return $this->response->success([], 'پست با موفقیت به سری اضافه شد.');
    }

    /**
     * Update the order of a series.
     *
     * This endpoint handles updating the order of a specified series.
     * It validates the request, checks for the existence of both the post and series,
     * and updates the order.
     *
     * @param PostsSeriesUpdateRequest $request The validated request containing post and series IDs and order
     *
     * @return JsonResponse Returns success or error response
     *
     * @author Behnam Moradi
     */
    public function update(int $id, PostsSeriesUpdateRequest $request): JsonResponse
    {
        $validated = $request->validated();
        // dd($id);
        $postSeries = $this->repository->findOrFail($id);

        $currentOrder = $postSeries->order;
        $newOrder     = $validated['newIndex'];

        if ($currentOrder !== $newOrder) {
            if ($currentOrder < $newOrder) {
                // Decrease order of posts between currentOrder and newOrder
                $this->repository->decreaseOrderBetween($currentOrder, $newOrder, $postSeries->series_id);
            } else {
                // Increase order of posts between newOrder and currentOrder
                $this->repository->increaseOrderBetween($newOrder, $currentOrder, $postSeries->series_id);
            }
        }

        $this->repository->update([
            'order' => $newOrder,
        ], $postSeries->id);

        return $this->response->success([], 'ترتیب مقالات با موفقیت تغییر کرد.');
    }

    /**
     * Remove a post from a series.
     *
     * This endpoint handles removing a post from a series. It validates the request,
     * checks if the post is in the series, deletes the PostsSeries record, and
     * adjusts the order of subsequent posts.
     *
     * @return JsonResponse Returns success or error response
     *
     * @author Behnam Moradi
     */
    public function delete(int $id): JsonResponse
    {
        // Check if the post is already in the series
        $model = $this->repository->findOrFail($id);

        // Decrement the order of subsequent posts
        $this->repository->decrementOrderAbove($model->series_id, $model->order);

        // Remove the post from the series
        $this->repository->delete($id);

        return $this->response->success([], 'پست با موفقیت از سری حذف شد.');
    }
}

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

namespace App\Modules\CMS\Services;

use App\Modules\CMS\Entities\PostsSeries;
use App\Modules\CMS\Repositories\PostsSeriesRepository;

/**
 * Service for adjusting the order of posts within a series.
 *
 * This service provides functionality to adjust the order of posts
 * in a series when their position changes.
 */
class OrderAdjustmentService
{
    protected $repository;

    /**
     * Create a new service instance.
     */
    public function __construct(PostsSeriesRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Adjust the order of posts in a series.
     *
     * This method adjusts the order of posts between the current and new order.
     * It returns true if the adjustment is successful, false otherwise.
     */
    public function adjustOrder(PostsSeries $postSeries, int $newOrder): bool
    {
        $currentOrder = $postSeries->order;

        if ($currentOrder === $newOrder) {
            return true;
        }
        if ($currentOrder < $newOrder) {
            // Decrease order of posts between currentOrder and newOrder
            return $this->repository->decreaseOrderBetween($currentOrder, $newOrder, $postSeries->series_id);
        }

        // Increase order of posts between newOrder and currentOrder
        return $this->repository->increaseOrderBetween($newOrder, $currentOrder, $postSeries->series_id);
    }
}

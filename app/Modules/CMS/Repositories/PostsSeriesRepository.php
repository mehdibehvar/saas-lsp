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

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Entities\PostsSeries;
use App\Repositories\BaseRepository;

class PostsSeriesRepository extends BaseRepository
{
    /**
     * Returns the fully qualified class name of the model.
     *
     * @return string The PostsSeries model class name
     *
     * @author Behnam Moradi
     */
    public function model(): string
    {
        return PostsSeries::class;
    }

    /**
     * Decrease the order of posts between startOrder and endOrder.
     *
     * This method decrements the order of all posts within a specified range
     * in a series, effectively shifting them down by one position.
     *
     * @param int $startOrder The start order
     * @param int $endOrder   The end order
     * @param int $seriesId   The post series ID
     *
     * @author Behnam Moradi
     */
    public function decreaseOrderBetween(int $startOrder, int $endOrder, int $seriesId): bool
    {
        // Decrease the order of posts between startOrder and endOrder
        $result = $this->model->where('series_id', $seriesId)
            ->whereBetween('order', [$startOrder + 1, $endOrder])
            ->decrement('order')
        ;

        if ($result) {
            return true;
        }

        return false;
    }

    /**
     * Increase the order of posts between startOrder and endOrder.
     *
     * This method increments the order of all posts within a specified range
     * in a series, effectively shifting them up by one position.
     *
     * @param int $startOrder The start order
     * @param int $endOrder   The end order
     * @param int $seriesId   The series ID
     *
     * @author Behnam Moradi
     */
    public function increaseOrderBetween(int $startOrder, int $endOrder, int $seriesId): bool
    {
        // Increase the order of posts between startOrder and endOrder
        $result = $this->model->where('series_id', $seriesId)
            ->whereBetween('order', [$startOrder, $endOrder - 1])
            ->increment('order')
        ;
        if ($result) {
            return true;
        }

        return false;
    }

    /**
     * Decrement the order of posts above a certain order in a series.
     *
     * This method decrements the order of all posts that have an order greater
     * than the specified order in a series.
     *
     * @param int $seriesId The post series ID
     * @param int $order    The order above which posts will be decremented
     *
     * @author Behnam Moradi
     */
    public function decrementOrderAbove(int $seriesId, int $order): bool
    {
        $result = $this->model->where('series_id', $seriesId)
            ->where('order', '>', $order)
            ->decrement('order')
        ;
        if ($result) {
            return true;
        }

        return false;
    }

    // Additional repository methods specific to PostsSeries can be added here
}

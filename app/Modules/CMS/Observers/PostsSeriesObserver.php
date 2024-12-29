<?php

namespace App\Modules\CMS\Observers;

use App\Modules\CMS\Repositories\PostsSeriesRepository;
use App\Modules\CMS\Entities\PostsSeries;

/**
 * Observer for handling events related to the PostsSeries model.
 *
 * This observer listens for deletion events on the PostsSeries model
 * and adjusts the order of other posts in the series accordingly.
 *
 * @package App\Modules\CMS\Observers
 */
class PostsSeriesObserver
{
    protected $repository;

    /**
     * Create a new observer instance.
     *
     * @param PostsSeriesRepository $repository
     * 
     * @author Behnam Moradi
     */
    public function __construct(PostsSeriesRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Handle the PostsSeries "deleting" event.
     *
     * @param PostsSeries $model
     * @return void
     * 
     * @author Behnam Moradi
     */
    public function deleting(PostsSeries $model)
    {
        // Decrement the order of subsequent posts
        $this->repository->decrementOrderAbove($model->series_id, $model->order);
    }
}

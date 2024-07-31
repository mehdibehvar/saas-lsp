<?php

namespace App\Modules\LMS\Product\Listeners;


use App\Core\Media\Events\MediaUploadedEvent;
use App\Modules\LMS\Product\Jobs\UpdateVideoDurationJob;

class ProductItemVideoUploadedListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function handle(MediaUploadedEvent $event): void
    {
        $productItem = $event->media->model;
        UpdateVideoDurationJob::dispatch($productItem);
    }
}

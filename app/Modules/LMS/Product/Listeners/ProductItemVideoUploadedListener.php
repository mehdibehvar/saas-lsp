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

namespace App\Modules\LMS\Product\Listeners;

use App\Core\Media\Events\MediaUploadedEvent;
use App\Modules\LMS\Product\Jobs\UpdateVideoDurationJob;

/** @deprecated */
class ProductItemVideoUploadedListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    public function handle(MediaUploadedEvent $event): void
    {
        deprecated_log();
        $productItem = $event->media->model;
        UpdateVideoDurationJob::dispatch($productItem);
    }
}

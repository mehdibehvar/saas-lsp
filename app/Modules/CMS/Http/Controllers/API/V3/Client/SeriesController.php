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

namespace App\Modules\CMS\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\CMS\Http\Transformers\V3\Client\SeriesTransformer;
use App\Modules\CMS\Repositories\SeriesRepository;

/**
 * API V3 Controller for managing Series.
 */
class SeriesController extends BaseClientAPIController
{
    /**
     * Initialize a new Series controller instance.
     */
    public function __construct()
    {
        parent::__construct(resolve(SeriesRepository::class), resolve(SeriesTransformer::class));
    }
}

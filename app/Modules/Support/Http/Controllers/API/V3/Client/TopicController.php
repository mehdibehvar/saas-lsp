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

namespace App\Modules\Support\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Support\Http\Transformers\V3\Client\TopicTransformer;
use App\Modules\Support\Repositories\TopicRepository;

class TopicController extends BaseClientAPIController
{
    public function __construct(TopicRepository $repository, TopicTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }
}

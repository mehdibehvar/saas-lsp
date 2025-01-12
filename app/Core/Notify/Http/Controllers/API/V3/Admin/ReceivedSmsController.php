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

namespace App\Core\Notify\Http\Controllers\API\V3\Admin;

use App\Core\Notify\Http\Transformers\V3\Admin\ReceivedSmsTransformer;
use App\Core\Notify\Repositories\ReceivedSmsRepository;
use App\Http\Controllers\BaseAdminAPIController;

class ReceivedSmsController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(ReceivedSmsRepository::class),
            resolve(ReceivedSmsTransformer::class)
        );
    }
}

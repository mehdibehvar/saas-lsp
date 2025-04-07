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

namespace App\Core\User\Http\Transformers\V3\Admin;

use App\Core\User\Entities\Job;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class JobTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'creator',
    ];

    public function includeCreator(Job $job): Item
    {
        $creator = $job->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
}

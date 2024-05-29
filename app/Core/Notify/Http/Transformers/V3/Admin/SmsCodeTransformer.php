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

namespace App\Core\Notify\Http\Transformers\V3\Admin;

use App\Core\BPMS\Entities\Task;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class SmsCodeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'entity',
    ];

    public function includeEntity(Task $task): Item
    {
        $entity = $task->entity;

        return $this->item($entity, new self($this->request), 'entity');
    }
}

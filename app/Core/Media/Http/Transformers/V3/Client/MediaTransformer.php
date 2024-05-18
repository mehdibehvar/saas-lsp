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

namespace App\Core\Media\Http\Transformers\V3\Client;

use App\Core\ActionLog\Entities\ActionLog;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class MediaTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'user',
        'entity',
    ];

    /** You can un-comment fields that want never present:
     * 'action',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'action',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'action',
     * ];*/
    public function includeUser(ActionLog $actionLog): Item
    {
        $user = $actionLog->user;

        return $this->item($user, new UserTransformer($this->request), 'user');
    }

    public function includeEntity(ActionLog $actionLog): Item
    {
        $entity = $actionLog->entity;

        return $this->item($entity, new self($this->request), 'entity');
    }
}

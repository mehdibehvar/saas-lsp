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

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Core\User\Entities\Resume;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class ResumeTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'user',
    ];

    /** You can un-comment fields that want never present:
     * 'type',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'type',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'type',
     * ];*/
    public function includeUser(Resume $resume): Item
    {
        $user = $resume->user;

        return $this->item($user, new SafeUserTransformer($this->request), 'user');
    }
}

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

namespace App\Modules\CMS\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;

class HookDownloadTransformer extends BaseTransformer
{
    protected array $defaultIncludes = [
        'hook',
        'user',
    ];

    protected array $availableIncludes = [
        'hook',
        'user',
    ];

    /* You can un-comment fields that want never present:
     * 'count',
     * ];*/

    /* You can un-comment fields that want never present:
     * 'count',
     * ];*/

    /* You can un-comment fields that want never present:
     * 'count',
     * ];*/
}

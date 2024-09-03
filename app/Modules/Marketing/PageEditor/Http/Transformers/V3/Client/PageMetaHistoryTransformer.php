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

namespace App\Modules\Marketing\PageEditor\Http\Transformers\V3\Client;

use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\Marketing\PageEditor\Entities\PageMetaHistory;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;

class PageMetaHistoryTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'creator',
    ];

    /** You can un-comment fields that want never present:
     * 'created_by',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'created_by',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'created_by',
     * ];*/
    public function includeCreator(PageMetaHistory $pageMetaHistory): Item
    {
        $creator = $pageMetaHistory->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }
}

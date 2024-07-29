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

namespace App\Modules\Marketing\Banner\Http\Transformers\V3\Admin;

use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;
use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Modules\Marketing\Banner\Entities\Banner;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class BannerTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'attachments',
        'media'
    ];

    /** You can un-comment fields that want never present:
     * 'ends_at',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'ends_at',
     * ];*/

    /** You can un-comment fields that want never present:
     * 'ends_at',
     * ];*/
    public function includeMedia(Banner $banner): Collection
    {
        $media = $banner->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}

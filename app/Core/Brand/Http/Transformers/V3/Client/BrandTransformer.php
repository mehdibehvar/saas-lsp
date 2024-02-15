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

namespace App\Core\Brand\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\Brand\Entities\Brand;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class BrandTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'attachments',
        'contactInfos'
    ];

//    protected array $defaultIncludes = [
//        'attachments',
//        'contactInfos'
//    ];
//
//
//    public function includeAttachments(Brand $brand): Collection
//    {
//        $attachments = $brand->attachments;
//
//        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
//    }
//
//    public function includeContactInfos(Brand $brand): Collection
//    {
//        $contactInfos = $brand->contactInfos;
//
//        return $this->collection($contactInfos, new BrandContactInfoTransformer($this->request), 'contactInfos');
//    }
}

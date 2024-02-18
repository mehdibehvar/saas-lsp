<?php

declare(strict_types=1);

namespace App\Core\Brand\Http\Transformers\V3\Admin;

use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;
use App\Core\Brand\Entities\Brand;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class BrandTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'attachments',
        'contactInfos',
    ];

    protected array $defaultIncludes = [
        'attachments',
        'contactInfos',
    ];

    public function includeAttachments(Brand $brand): Collection
    {
        $attachments = $brand->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeContactInfos(Brand $brand): Collection
    {
        $contactInfos = $brand->contactInfos;

        return $this->collection($contactInfos, new BrandContactInfoTransformer($this->request), 'contactInfos');
    }
}

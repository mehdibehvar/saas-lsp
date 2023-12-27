<?php

namespace App\Core\GalleryImage\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\GalleryImage\Entities\GalleryImage;
use App\Core\Term\Http\Transformers\V3\Client\TermTransformer;
use App\Modules\Shop\Entities\Product;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Item;


class GalleryImageTransformer extends BaseTransformer
{
    protected array $defaultIncludes = [
        'attachment'
    ];

    public function includeAttachment(GalleryImage $galleryImage): Item
    {
        return $this->item($galleryImage->attachment, new AttachmentTransformer($this->request));
    }
}

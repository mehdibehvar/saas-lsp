<?php

namespace App\Modules\Marketing\Banner\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Marketing\Banner\Entities\Banner;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class BannerTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'slug',
		'title',
		'image',
		'url',
		'width',
		'height',
		'is_active',
		'starts_at',
		'ends_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'slug',
		'title',
		'image',
		'url',
		'width',
		'height',
		'is_active',
		'starts_at',
		'ends_at',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'title',
		'image',
		'url',
		'width',
		'height',
		'is_active',
		'starts_at',
		'ends_at',
	];*/

    public function includeAttachments(Banner $banner): Collection
    {
        $attachments = $banner->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}

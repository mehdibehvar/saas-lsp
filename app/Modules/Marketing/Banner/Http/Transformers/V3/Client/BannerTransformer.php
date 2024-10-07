<?php

namespace App\Modules\Marketing\Banner\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use App\Modules\Marketing\Banner\Entities\Banner;

class BannerTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'media'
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

    public function includeMedia(Banner $banner): Collection
    {
        $media = $banner->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

}

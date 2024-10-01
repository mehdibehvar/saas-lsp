<?php

namespace App\Modules\Support\Http\Transformers\V3\Client;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Support\Entities\Community;

class CommunityTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'topics',
		'parent',
		'children',
        'media'
	];

    protected array $additionalFields = [
        'icon',
    ];

    public function includeTopics(Community $community): Collection
    {
        $topics = $community->topics;

        return $this->collection($topics, new TopicTransformer($this->request), 'topics');
    }

    public function includeParent(Community $community): Item
    {
        $parent = $community->parent;

        return $this->item($parent, new CommunityTransformer($this->request), 'parent');
    }

    public function includeChildren(Community $community): Collection
    {
        $children = $community->children;

        return $this->collection($children, new CommunityTransformer($this->request), 'children');
    }

    public function includeMedia(Community $community): Collection
    {
        $media = $community->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function addIcon(Community $community): array|Collection
    {
        return MediaTransformUtility::handle($community, MediaCollectionEnum::ICON, MediaTransformTypeEnum::IMAGE);
    }
}

<?php

namespace App\Modules\Support\Http\Transformers\V3\Client;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\ImageTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Support\Entities\Community;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class CommunityTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'topics',
		'parent',
		'children',
		'attachments',
        'media'
	];

    protected array $fieldsTransformer = [
        'icon_image' => ImageTransformer::class,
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

    public function includeAttachments(Community $community): Collection
    {
        $attachments = $community->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Community $community): Collection
    {
        $media = $community->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function addIcon(Community $community): array|Collection
    {
        $image = $community->getFirstMedia(MediaCollectionEnum::ICON->value);
        if (!$image) {
            return [];
        }

        $imageTransformer = resolve(\App\Core\Media\Http\Transformers\V3\Client\ImageTransformer::class);
        return $imageTransformer->transform($image);
    }
}

<?php

namespace App\Modules\Support\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Http\Transformers\V3\Client\TopicTransformer;
use App\Modules\Support\Http\Transformers\V3\Client\CommunityTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class CommunityTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'topics',
		'parent',
		'children',
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'slug',
		'name_en',
		'name_fa',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'slug',
		'name_en',
		'name_fa',
		'is_active',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'name_en',
		'name_fa',
		'is_active',
	];*/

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

}

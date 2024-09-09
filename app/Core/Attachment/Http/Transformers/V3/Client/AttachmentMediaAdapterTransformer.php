<?php

namespace App\Core\Attachment\Http\Transformers\V3\Client;

use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\Attachment\Entities\Attachment;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\HasAttachmentTransformer;

class AttachmentMediaAdapterTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'creator',
//		'entities',
	];

    protected array $additionalFields = [
        'full_url'
    ];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'size',
		'type',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'size',
		'type',
		'created_by',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'size',
		'type',
		'created_by',
	];*/

    public function includeCreator(MediaEntityContract $media): Item
    {
        $creator = $media->user;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

//    public function includeEntities(Attachment $attachment): Collection
//    {
//        $entities = $attachment->entities;
//
//        return $this->collection($entities, new HasAttachmentTransformer($this->request), 'entities');
//    }

    public function addFullUrl(MediaEntityContract $media)
    {
        return $media->full_path_url;
    }
}

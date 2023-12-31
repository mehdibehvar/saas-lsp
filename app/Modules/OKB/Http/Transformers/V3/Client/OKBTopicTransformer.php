<?php

namespace App\Modules\OKB\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\OKB\Entities\OKBTopic;
use App\Modules\OKB\Http\Transformers\V3\Client\OKBReplyTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\SuperType\Http\Transformers\V3\Client\SuperTypeTransformer;
use App\Modules\OKB\Http\Transformers\V3\Client\OKBTopicTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class OKBTopicTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'replies',
		'creator',
		'customType',
		'entity',
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'creator_id',
		'super_type_id',
		'title',
		'content',
		'is_public',
		'views',
		'likes',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'creator_id',
		'super_type_id',
		'title',
		'content',
		'is_public',
		'views',
		'likes',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'creator_id',
		'super_type_id',
		'title',
		'content',
		'is_public',
		'views',
		'likes',
	];*/

    public function includeReplies(OKBTopic $oKBTopic): Collection
    {
        $replies = $oKBTopic->replies;

        return $this->collection($replies, new OKBReplyTransformer($this->request), 'replies');
    }
    public function includeCreator(OKBTopic $oKBTopic): Item
    {
        $creator = $oKBTopic->creator;

        return $this->item($creator, new UserTransformer($this->request), 'creator');
    }
    public function includeCustomType(OKBTopic $oKBTopic): Item
    {
        $customType = $oKBTopic->customType;

        return $this->item($customType, new SuperTypeTransformer($this->request), 'customType');
    }
    public function includeEntity(OKBTopic $oKBTopic): Item
    {
        $entity = $oKBTopic->entity;

        return $this->item($entity, new OKBTopicTransformer($this->request), 'entity');
    }
    public function includeAttachments(OKBTopic $oKBTopic): Collection
    {
        $attachments = $oKBTopic->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}

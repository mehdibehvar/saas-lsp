<?php

namespace App\Modules\Support\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Support\Entities\Reply;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\Support\Http\Transformers\V3\Client\TopicTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class ReplyTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'replier',
		'topic',
		'attachments',
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'replier_id',
		'topic_id',
		'content',
		'is_verified',
		'likes',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'replier_id',
		'topic_id',
		'content',
		'is_verified',
		'likes',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'replier_id',
		'topic_id',
		'content',
		'is_verified',
		'likes',
	];*/

    public function includeReplier(Reply $reply): Item
    {
        $replier = $reply->replier;

        return $this->item($replier, new SafeUserTransformer($this->request), 'replier');
    }

    public function includeTopic(Reply $reply): Item
    {
        $topic = $reply->topic;

        return $this->item($topic, new TopicTransformer($this->request), 'topic');
    }

    public function includeAttachments(Reply $reply): Collection
    {
        $attachments = $reply->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

}

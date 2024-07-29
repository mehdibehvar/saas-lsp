<?php

namespace App\Modules\OKB\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\OKB\Entities\OKBReply;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\OKB\Http\Transformers\V3\Client\OKBTopicTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class OKBReplyTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'replier',
		'topic',
		'attachments',
        'media'
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'replier_id',
		'okb_topic_id',
		'content',
		'likes',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'replier_id',
		'okb_topic_id',
		'content',
		'likes',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'replier_id',
		'okb_topic_id',
		'content',
		'likes',
	];*/

    public function includeReplier(OKBReply $oKBReply): Item
    {
        $replier = $oKBReply->replier;

        return $this->item($replier, new SafeUserTransformer($this->request), 'replier');
    }

    public function includeTopic(OKBReply $oKBReply): Item
    {
        $topic = $oKBReply->topic;

        return $this->item($topic, new OKBTopicTransformer($this->request), 'topic');
    }

    public function includeAttachments(OKBReply $oKBReply): Collection
    {
        $attachments = $oKBReply->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(OKBReply $oKBReply): Collection
    {
        $media = $oKBReply->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

}

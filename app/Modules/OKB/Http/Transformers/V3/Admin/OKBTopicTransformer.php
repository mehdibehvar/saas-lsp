<?php

namespace App\Modules\OKB\Http\Transformers\V3\Admin;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\OKB\Entities\OKBTopic;
use App\Core\User\Http\Transformers\V3\Admin\UserTransformer;
use App\Core\SuperType\Http\Transformers\V3\Admin\SuperTypeTransformer;
use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;

class OKBTopicTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'replies',
		'creator',
		'customType',
		'entity',
		'attachments',
        'media'
	];

    protected array $additionalFields = [
        'voice',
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

    public function includeMedia(OKBTopic $oKBTopic): Collection
    {
        $media = $oKBTopic->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function addVoice(OKBTopic $oKBTopic): array|Collection
    {
        $voice = $oKBTopic->getFirstMedia(MediaCollectionEnum::AUDIO->value);
        if (!$voice) {
            return [];
        }

        $mediaTransformer = resolve(\App\Core\Media\Http\Transformers\V3\Client\MediaTransformer::class);
        return $mediaTransformer->transform($voice);
    }
}

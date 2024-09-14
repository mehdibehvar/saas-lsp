<?php

namespace App\Modules\OKB\Http\Transformers\V3\Client;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\OKB\Entities\OKBTopic;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Core\SuperType\Http\Transformers\V3\Client\SuperTypeTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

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

    protected array $hiddenFieldsInTransformMany = [];

    protected array $additionalFields = [
        'voice',
    ];

    public function includeReplies(OKBTopic $oKBTopic): Collection
    {
        $replies = $oKBTopic->replies;

        return $this->collection($replies, new OKBReplyTransformer($this->request), 'replies');
    }

    public function includeCreator(OKBTopic $oKBTopic): Item
    {
        $creator = $oKBTopic->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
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

        $mediaTransformer = resolve(MediaTransformer::class);
        return $mediaTransformer->transform($voice);
    }
}

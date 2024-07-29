<?php

namespace App\Modules\Support\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Modules\Support\Entities\Topic;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;

class TopicTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
		'replies',
		'creator',
		'community',
		'entity',
		'lastReplier',
		'resolver',
		'attachments',
        'media'
	];

    /** You can un-comment fields that want never present:
     protected array $hiddenFieldsInTransformMany = [
		'id',
		'creator_id',
		'section',
		'hide_in_community',
		'title',
		'content',
		'status',
		'views',
		'likes',
		'reply_count',
		'is_anonymous',
	];*/

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
		'id',
		'creator_id',
		'section',
		'hide_in_community',
		'title',
		'content',
		'status',
		'views',
		'likes',
		'reply_count',
		'is_anonymous',
	];*/

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'creator_id',
		'section',
		'hide_in_community',
		'title',
		'content',
		'status',
		'views',
		'likes',
		'reply_count',
		'is_anonymous',
	];*/

    public function includeReplies(Topic $topic): Collection
    {
        $replies = $topic->replies;

        return $this->collection($replies, new ReplyTransformer($this->request), 'replies');
    }

    public function includeCreator(Topic $topic): Item
    {
        $creator = $topic->creator;

        return $this->item($creator, new SafeUserTransformer($this->request), 'creator');
    }

    public function includeCommunity(Topic $topic): Item
    {
        $community = $topic->community;

        return $this->item($community, new CommunityTransformer($this->request), 'community');
    }

    public function includeEntity(Topic $topic): Item
    {
        $entity = $topic->entity;

        return $this->item($entity, new TopicTransformer($this->request), 'entity');
    }

    public function includeLastReplier(Topic $topic): Item
    {
        $lastReplier = $topic->lastReplier;

        return $this->item($lastReplier, new SafeUserTransformer($this->request), 'lastReplier');
    }

    public function includeResolver(Topic $topic): Item
    {
        $resolver = $topic->resolver;

        return $this->item($resolver, new SafeUserTransformer($this->request), 'resolver');
    }

    public function includeAttachments(Topic $topic): Collection
    {
        $attachments = $topic->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(Topic $topic): Collection
    {
        $media = $topic->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

}

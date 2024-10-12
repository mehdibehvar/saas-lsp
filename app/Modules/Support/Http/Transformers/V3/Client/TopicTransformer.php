<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Support\Http\Transformers\V3\Client;

use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\User\Http\Transformers\V3\Client\SafeUserTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Client\ProductItemTransformer;
use App\Modules\Support\Entities\Topic;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class TopicTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'replies',
        'creator',
        'community',
        'entity',
        'lastReplier',
        'resolver',
        'media',
    ];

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

        return $this->item($entity, new ProductItemTransformer($this->request), 'entity');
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

    public function includeMedia(Topic $topic): Collection
    {
        $media = $topic->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }
}

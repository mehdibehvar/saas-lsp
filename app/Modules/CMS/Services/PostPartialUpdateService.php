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

namespace App\Modules\CMS\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\CMS\DTOs\PostUpdatePartialDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Events\Posts\PostPublished;
use App\Modules\CMS\Events\Posts\PostUpdated;
use App\Modules\CMS\Exceptions\Business\PostApplicationException;
use Illuminate\Support\Facades\Storage;

class PostPartialUpdateService
{
    public function __construct(
        private Post $post,
        private PostUpdatePartialDTO $partialDTO,
        private TermRepository $termRepository
    ) {
    }

    public function updateInfo(): Post
    {
        if (!$this->partialDTO->getUser()) {
            throw PostApplicationException::userIsRequired();
        }

        $this->post->title         = $this->partialDTO->getTitle()        ?? $this->post->title;
        $this->post->slug          = $this->partialDTO->getSlug()         ?? $this->post->slug;
        $this->post->type          = $this->partialDTO->getType()         ?? $this->post->type;
        $this->post->content       = $this->partialDTO->getContent()      ?? $this->post->content;
        $this->post->persona_ids   = $this->partialDTO->getPersonaIds()   ?? $this->post->persona_ids;
        $this->post->vocabulary_en = $this->partialDTO->getVocabularyEn() ?? $this->post->vocabulary_en;
        $this->post->vocabulary_fa = $this->partialDTO->getVocabularyFa() ?? $this->post->vocabulary_fa;
        $this->post->deadline      = $this->partialDTO->getDeadLine()     ?? $this->post->deadline;
        $this->post->save();

        $this->updateTerms($this->post);

        // event(new PostUpdated($this->post, $this->partialDTO->getUser()));

        return $this->post;
    }

    public function updateStatus(): bool
    {
        $this->validateUser();
        $this->updatePostStatus();
        $this->handlePostPublishingEvent();

        return true;
    }

    public function updateThumbnail(): ?string
    {
        if (!$this->partialDTO->getThumbnail()) {
            return null;
        }

        $thumbnail           = json_decode($this->partialDTO->getThumbnail(), true);
        $thumbnail['type']   = 'thumbnail';
        $attachmentThumbnail = Attachment::createOrUpdate($thumbnail);
        $thumbnailFullUrl    = Storage::url($attachmentThumbnail->url);
        $this->post->attachments()->attach($attachmentThumbnail);
        $this->post->thumbnail = $thumbnailFullUrl;

        return $thumbnailFullUrl;
    }

    private function validateUser(): void
    {
        if (!$this->partialDTO->getUser()) {
            throw PostApplicationException::userIsRequired();
        }
    }

    private function updatePostStatus(): void
    {
        $this->post->status = $this->partialDTO->getStatus();

        if (PostStatus::Published
            !== $this->post->getOriginal('status')
            && PostStatus::Published === $this->post->status
        ) {
            $this->post->published_at = now();
        }

        $this->post->save();
    }

    private function handlePostPublishingEvent(): void
    {
        if (PostStatus::Published === $this->post->status && $this->post->isDirty('status')) {
            event(new PostPublished($this->post, $this->partialDTO->getUser()));
        }
    }

    private function updateTerms(Post $post): bool
    {
        if ($this->partialDTO->getCategories() || $this->partialDTO->getTags()) {
            $this->termRepository->syncTerms(
                $post,
                $this->partialDTO->getTags(),
                $this->partialDTO->getCategories(),
                (int) $this->partialDTO->getMainCategory()
            );

            return true;
        }

        return false;
    }
}

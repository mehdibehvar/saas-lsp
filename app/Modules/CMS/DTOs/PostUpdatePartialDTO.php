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

namespace App\Modules\CMS\DTOs;

use App\Core\General\Utilities\OrNull;
use App\Core\User\Entities\User;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Http\Request;

class PostUpdatePartialDTO
{
    private ?array $personaIds;

    private User $user;

    private array $tags;

    private array $categories;

    private ?string $title;

    private ?string $slug;

    private ?PostType $type;

    private ?string $content;

    private ?string $thumbnail;

    private ?string $media;

    private ?string $mediaName;

    private ?string $vocabularyEn;

    private ?string $vocabularyFa;

    private ?string $deadLine;

    private ?int $mainCategory;

    private ?PostStatus $status;

    public static function fromRequest(Request $request): self
    {
        $self               = new self();
        $self->title        = $request->get('title');
        $self->slug         = $request->get('slug');
        $self->type         = $request->has('type') ? PostType::tryFrom($request->get('type')) : null;
        $self->content      = $request->get('content');
        $self->thumbnail    = $request->get('thumbnail');
        $self->media        = $request->get('media');
        $self->mediaName    = $request->get('media_name');
        $self->vocabularyEn = $request->get('vocabulary_en');
        $self->vocabularyFa = $request->get('vocabulary_fa');
        $self->tags         = $request->get('tags', []);
        $self->categories   = $request->get('categories', []);
        $self->mainCategory = OrNull::intOrNull($request->get('main_category'));
        $self->status       = $request->has('status') ? PostStatus::tryFrom($request->get('status')) : null;
        $self->personaIds   = $request->get('persona_ids');
        $self->deadLine     = $request->get('deadline');

        return $self;
    }

    public function getThumbnail(): ?string
    {
        return $this->thumbnail;
    }

    public function setThumbnail(string $thumbnail): self
    {
        $this->thumbnail = $thumbnail;

        return $this;
    }

    public function getStatus(): ?PostStatus
    {
        return $this->status;
    }

    public function setStatus(PostStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getType(): ?PostType
    {
        return $this->type;
    }

    public function setType(PostType $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;

        return $this;
    }

    public function getMedia(): ?string
    {
        return $this->media;
    }

    public function setMedia(string $media): self
    {
        $this->media = $media;

        return $this;
    }

    public function getMediaName(): string
    {
        return $this->mediaName;
    }

    public function setMediaName(string $mediaName): self
    {
        $this->mediaName = $mediaName;

        return $this;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function setTags(array $tags): self
    {
        $this->tags = $tags;

        return $this;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function setCategories(array $categories): self
    {
        $this->categories = $categories;

        return $this;
    }

    public function getMainCategory(): ?int
    {
        return $this->mainCategory;
    }

    public function setMainCategory(int $mainCategory): self
    {
        $this->mainCategory = $mainCategory;

        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getPersonaIds(): ?array
    {
        return $this->personaIds;
    }

    public function setPersonaIds(array $personaIds): void
    {
        $this->personaIds = $personaIds;
    }

    public function getVocabularyEn(): ?string
    {
        return $this->vocabularyEn;
    }

    public function setVocabularyEn(string $vocabularyEn): void
    {
        $this->vocabularyEn = $vocabularyEn;
    }

    public function getVocabularyFa(): ?string
    {
        return $this->vocabularyFa;
    }

    public function setVocabularyFa(string $vocabularyFa): void
    {
        $this->vocabularyFa = $vocabularyFa;
    }

    public function getDeadLine(): ?string
    {
        return $this->deadLine;
    }

    public function setDeadLine(string $deadLine): void
    {
        $this->deadLine = $deadLine;
    }

    public function isTypePodcastOrVideo(): bool
    {
        if (!$this->getType()) {
            return false;
        }

        return \in_array($this->getType(), [
            PostType::Video,
            PostType::Podcast,
        ], true);
    }
}

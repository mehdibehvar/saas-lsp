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
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;

/**
 * Data transfer object for modifying post data.
 *
 * @author Behnam Moradi
 */
class PostModifyDTO
{
    /**
     * The slug of the post.
     */
    private ?string $slug = null;

    /**
     * The WordPress slug of the post.
     */
    private ?string $wpSlug = null;

    /**
     * The content of the post.
     */
    private ?string $content = null;

    /**
     * The post type.
     */
    private ?PostType $type = null;

    /**
     * The author ID.
     */
    private ?int $authorId = null;

    /**
     * The creator ID.
     */
    private ?int $creatorId = null;

    /**
     * The post title.
     */
    private ?string $title = null;

    /**
     * The post status.
     */
    private ?PostStatus $status = null;

    /**
     * Indicates if the post is featured.
     */
    private ?bool $isFeatured = null;

    /**
     * The post deadline.
     */
    private ?string $deadline = null;

    /**
     * The category IDs.
     */
    private ?array $categoryIds = null;

    /**
     * The main category.
     */
    private ?int $mainCategory = null;

    /**
     * The tag IDs.
     */
    private ?array $tagIds = null;

    /**
     * The persona IDs.
     */
    private ?array $personaIds = null;

    /**
     * The vocabulary in English.
     */
    private ?string $vocabularyEn = null;

    /**
     * The vocabulary in Persian.
     */
    private ?string $vocabularyFa = null;

    /**
     * The SEO data.
     */
    private ?array $seo = null;

    /**
     * A note for the post.
     */
    private ?string $note = null;

    /**
     * The unique ID.
     */
    private ?string $uniqueId = null;

    /**
     * The media unique ID.
     */
    private ?string $mediaUniqueId = null;

    /**
     * The gallery unique ID.
     */
    private ?string $galleryUniqueId = null;

    /**
     * Creates a new instance from a validated request.
     *
     * @param array $validatedData the validated request data
     */
    public static function fromRequest(array $validatedData): self
    {
        $self                  = new self();
        $self->slug            = $validatedData['slug']    ?? null;
        $self->wpSlug          = $validatedData['wp_slug'] ?? null;
        $self->content         = $validatedData['content'] ?? null;
        $self->type            = isset($validatedData['type']) ? PostType::tryFrom($validatedData['type']) : null;
        $self->authorId        = OrNull::intOrNull($validatedData['author_id']);
        $self->creatorId       = $validatedData['creator_id'] ?? auth()->id();
        $self->title           = $validatedData['post_title'] ?? null;
        $self->status          = isset($validatedData['status']) ? PostStatus::tryFrom($validatedData['status']) : null;
        $self->isFeatured      = $validatedData['is_featured']  ?? null;
        $self->deadline        = $validatedData['deadline']     ?? null;
        $self->categoryIds     = $validatedData['category_ids'] ?? null;
        $self->mainCategory    = OrNull::intOrNull($validatedData['main_category'] ?? '');
        $self->tagIds          = $validatedData['tag_ids']           ?? null;
        $self->personaIds      = $validatedData['persona_ids']       ?? null;
        $self->vocabularyEn    = $validatedData['vocabulary_en']     ?? null;
        $self->vocabularyFa    = $validatedData['vocabulary_fa']     ?? null;
        $self->seo             = $validatedData['seo']               ?? null;
        $self->note            = $validatedData['note']              ?? null;
        $self->uniqueId        = $validatedData['unique_id']         ?? null;
        $self->mediaUniqueId   = $validatedData['media_unique_id']   ?? null;
        $self->galleryUniqueId = $validatedData['gallery_unique_id'] ?? null;

        return $self;
    }

    /**
     * Returns an array of non-null properties.
     */
    public function toArray(): array
    {
        return array_filter([
            'slug'              => $this->slug,
            'wp_slug'           => $this->wpSlug,
            'content'           => $this->content,
            'type'              => $this->type?->value,
            'author_id'         => $this->authorId,
            'creator_id'        => $this->creatorId,
            'title'             => $this->title,
            'status'            => $this->status?->value,
            'is_featured'       => $this->isFeatured,
            'deadline'          => $this->deadline,
            'category_ids'      => $this->categoryIds,
            'main_category'     => $this->mainCategory,
            'tag_ids'           => $this->tagIds,
            'persona_ids'       => $this->personaIds,
            'vocabulary_en'     => $this->vocabularyEn,
            'vocabulary_fa'     => $this->vocabularyFa,
            'seo'               => $this->seo,
            'note'              => $this->note,
            'unique_id'         => $this->uniqueId,
            'media_unique_id'   => $this->mediaUniqueId,
            'gallery_unique_id' => $this->galleryUniqueId,
        ], static function ($value) {
            return null !== $value;
        });
    }

    /**
     * Get the slug of the post.
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /**
     * Get the WordPress slug of the post.
     */
    public function getWpSlug(): ?string
    {
        return $this->wpSlug;
    }

    /**
     * Get the content of the post.
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * Get the post type.
     */
    public function getType(): ?PostType
    {
        return $this->type;
    }

    /**
     * Get the author ID.
     */
    public function getAuthorId(): ?int
    {
        return $this->authorId;
    }

    /**
     * Get the creator ID.
     */
    public function getCreatorId(): ?int
    {
        return $this->creatorId;
    }

    /**
     * Get the post title.
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * Get the post status.
     */
    public function getStatus(): ?PostStatus
    {
        return $this->status;
    }

    /**
     * Check if the post is featured.
     */
    public function getIsFeatured(): ?bool
    {
        return $this->isFeatured;
    }

    /**
     * Get the post deadline.
     */
    public function getDeadline(): ?string
    {
        return $this->deadline;
    }

    /**
     * Get the category IDs.
     */
    public function getCategoryIds(): ?array
    {
        return $this->categoryIds;
    }

    /**
     * Get the main category.
     */
    public function getMainCategory(): ?int
    {
        return $this->mainCategory;
    }

    /**
     * Get the tag IDs.
     */
    public function getTagIds(): ?array
    {
        return $this->tagIds;
    }

    /**
     * Get the persona IDs.
     */
    public function getPersonaIds(): ?array
    {
        return $this->personaIds;
    }

    /**
     * Get the vocabulary in English.
     */
    public function getVocabularyEn(): ?string
    {
        return $this->vocabularyEn;
    }

    /**
     * Get the vocabulary in Persian.
     */
    public function getVocabularyFa(): ?string
    {
        return $this->vocabularyFa;
    }

    /**
     * Get the SEO data.
     */
    public function getSeo(): ?array
    {
        return $this->seo;
    }

    /**
     * Get the note.
     */
    public function getNote(): ?string
    {
        return $this->note;
    }

    /**
     * Get the unique ID.
     */
    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }

    /**
     * Get the media unique ID.
     */
    public function getMediaUniqueId(): ?string
    {
        return $this->mediaUniqueId;
    }

    /**
     * Get the gallery unique ID.
     */
    public function getGalleryUniqueId(): ?string
    {
        return $this->galleryUniqueId;
    }

    /**
     * Set the unique ID.
     */
    public function setUniqueId(?string $uniqueId): self
    {
        $this->uniqueId = $uniqueId;

        return $this;
    }

    /**
     * Set the featured status.
     */
    public function setIsFeatured(?bool $is_featured): self
    {
        $this->isFeatured = $is_featured;

        return $this;
    }
}

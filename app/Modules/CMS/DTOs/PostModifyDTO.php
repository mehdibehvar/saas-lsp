<?php

declare(strict_types=1);

namespace App\Modules\CMS\DTOs;

use App\Core\General\Utilities\OrNull;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;

/**
 * Data transfer object for modifying post data.
 *
 * @package App\Modules\CMS\DTOs
 * @author Behnam Moradi
 */
class PostModifyDTO
{
    /**
     * The slug of the post.
     *
     * @var string|null
     */
    private ?string $slug = null;

    /**
     * The WordPress slug of the post.
     *
     * @var string|null
     */
    private ?string $wpSlug = null;

    /**
     * The content of the post.
     *
     * @var string|null
     */
    private ?string $content = null;

    /**
     * The post type.
     *
     * @var PostType|null
     */
    private ?PostType $type = null;

    /**
     * The author ID.
     *
     * @var int|null
     */
    private ?int $authorId = null;

    /**
     * The creator ID.
     *
     * @var int|null
     */
    private ?int $creatorId = null;

    /**
     * The post title.
     *
     * @var string|null
     */
    private ?string $title = null;

    /**
     * The post status.
     *
     * @var PostStatus|null
     */
    private ?PostStatus $status = null;

    /**
     * Indicates if the post is featured.
     *
     * @var bool|null
     */
    private ?bool $isFeatured = null;

    /**
     * The post deadline.
     *
     * @var string|null
     */
    private ?string $deadline = null;

    /**
     * The category IDs.
     *
     * @var array|null
     */
    private ?array $categoryIds = null;

    /**
     * The main category.
     *
     * @var int|null
     */
    private ?int $mainCategory = null;

    /**
     * The tag IDs.
     *
     * @var array|null
     */
    private ?array $tagIds = null;

    /**
     * The persona IDs.
     *
     * @var array|null
     */
    private ?array $personaIds = null;

    /**
     * The vocabulary in English.
     *
     * @var string|null
     */
    private ?string $vocabularyEn = null;

    /**
     * The vocabulary in Persian.
     *
     * @var string|null
     */
    private ?string $vocabularyFa = null;

    /**
     * The SEO data.
     *
     * @var array|null
     */
    private ?array $seo = null;

    /**
     * A note for the post.
     *
     * @var string|null
     */
    private ?string $note = null;

    /**
     * The unique ID.
     *
     * @var string|null
     */
    private ?string $unique_id = null;

    /**
     * The media unique ID.
     *
     * @var string|null
     */
    private ?string $media_unique_id = null;

    /**
     * The gallery unique ID.
     *
     * @var array|null
     */
    private ?array $gallery_unique_id = null;

    /**
     * Creates a new instance from a validated request.
     *
     * @param array $validatedData The validated request data.
     * @return self
     */
    public static function fromRequest(array $validatedData): self
    {
        $self = new self();
        $self->slug = $validatedData['slug'] ?? null;
        $self->wpSlug = $validatedData['wp_slug'] ?? null;
        $self->content = $validatedData['content'] ?? null;
        $self->type = isset($validatedData['type']) ? PostType::tryFrom($validatedData['type']) : null;
        $self->authorId = OrNull::intOrNull($validatedData['author_id']);
        $self->creatorId = $validatedData['creator_id'] ?? auth()->id();
        $self->title = $validatedData['post_title'] ?? null;
        $self->status = isset($validatedData['status']) ? PostStatus::tryFrom($validatedData['status']) : null;
        $self->isFeatured = $validatedData['is_featured'] ?? null;
        $self->deadline = $validatedData['deadline'] ?? null;
        $self->categoryIds = $validatedData['category_ids'] ?? null;
        $self->mainCategory = OrNull::intOrNull($validatedData['main_category'] ?? '');
        $self->tagIds = $validatedData['tag_ids'] ?? null;
        $self->personaIds = $validatedData['persona_ids'] ?? null;
        $self->vocabularyEn = $validatedData['vocabulary_en'] ?? null;
        $self->vocabularyFa = $validatedData['vocabulary_fa'] ?? null;
        $self->seo = $validatedData['seo'] ?? null;
        $self->note = $validatedData['note'] ?? null;
        $self->unique_id = $validatedData['unique_id'] ?? null;
        $self->media_unique_id = $validatedData['media_unique_id'] ?? null;
        $self->gallery_unique_id = $validatedData['gallery_unique_id'] ?? null;

        return $self;
    }

    /**
     * Returns an array of non-null properties.
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'slug' => $this->slug,
            'wp_slug' => $this->wpSlug,
            'content' => $this->content,
            'type' => $this->type?->value,
            'author_id' => $this->authorId,
            'creator_id' => $this->creatorId,
            'title' => $this->title,
            'status' => $this->status?->value,
            'is_featured' => $this->isFeatured,
            'deadline' => $this->deadline,
            'category_ids' => $this->categoryIds,
            'main_category' => $this->mainCategory,
            'tag_ids' => $this->tagIds,
            'persona_ids' => $this->personaIds,
            'vocabulary_en' => $this->vocabularyEn,
            'vocabulary_fa' => $this->vocabularyFa,
            'seo' => $this->seo,
            'note' => $this->note,
            'unique_id' => $this->unique_id,
            'media_unique_id' => $this->media_unique_id,
            'gallery_unique_id' => $this->gallery_unique_id,
        ], function ($value) {
            return $value !== null;
        });
    }

    /**
     * Get the slug of the post.
     *
     * @return string|null
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /**
     * Get the WordPress slug of the post.
     *
     * @return string|null
     */
    public function getWpSlug(): ?string
    {
        return $this->wpSlug;
    }

    /**
     * Get the content of the post.
     *
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * Get the post type.
     *
     * @return PostType|null
     */
    public function getType(): ?PostType
    {
        return $this->type;
    }

    /**
     * Get the author ID.
     *
     * @return int|null
     */
    public function getAuthorId(): ?int
    {
        return $this->authorId;
    }

    /**
     * Get the creator ID.
     *
     * @return int|null
     */
    public function getCreatorId(): ?int
    {
        return $this->creatorId;
    }

    /**
     * Get the post title.
     *
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * Get the post status.
     *
     * @return PostStatus|null
     */
    public function getStatus(): ?PostStatus
    {
        return $this->status;
    }

    /**
     * Check if the post is featured.
     *
     * @return bool|null
     */
    public function getIsFeatured(): ?bool
    {
        return $this->isFeatured;
    }

    /**
     * Get the post deadline.
     *
     * @return string|null
     */
    public function getDeadline(): ?string
    {
        return $this->deadline;
    }

    /**
     * Get the category IDs.
     *
     * @return array|null
     */
    public function getCategoryIds(): ?array
    {
        return $this->categoryIds;
    }

    /**
     * Get the main category.
     *
     * @return int|null
     */
    public function getMainCategory(): ?int
    {
        return $this->mainCategory;
    }

    /**
     * Get the tag IDs.
     *
     * @return array|null
     */
    public function getTagIds(): ?array
    {
        return $this->tagIds;
    }

    /**
     * Get the persona IDs.
     *
     * @return array|null
     */
    public function getPersonaIds(): ?array
    {
        return $this->personaIds;
    }

    /**
     * Get the vocabulary in English.
     *
     * @return string|null
     */
    public function getVocabularyEn(): ?string
    {
        return $this->vocabularyEn;
    }

    /**
     * Get the vocabulary in Persian.
     *
     * @return string|null
     */
    public function getVocabularyFa(): ?string
    {
        return $this->vocabularyFa;
    }

    /**
     * Get the SEO data.
     *
     * @return array|null
     */
    public function getSeo(): ?array
    {
        return $this->seo;
    }

    /**
     * Get the note.
     *
     * @return string|null
     */
    public function getNote(): ?string
    {
        return $this->note;
    }

    /**
     * Get the unique ID.
     *
     * @return string|null
     */
    public function getUniqueId(): ?string
    {
        return $this->unique_id;
    }

    /**
     * Get the media unique ID.
     *
     * @return string|null
     */
    public function getMediaUniqueId(): ?string
    {
        return $this->media_unique_id;
    }

    /**
     * Get the gallery unique ID.
     *
     * @return array|null
     */
    public function getGalleryUniqueId(): ?array
    {
        return $this->gallery_unique_id;
    }

    /**
     * Set the unique ID.
     *
     * @param string|null $unique_id
     * @return self
     */
    public function setUniqueId(?string $unique_id): self
    {
        $this->unique_id = $unique_id;

        return $this;
    }

    /**
     * Set the featured status.
     *
     * @param bool|null $is_featured
     * @return self
     */
    public function setIsFeatured(?bool $is_featured): self
    {
        $this->isFeatured = $is_featured;

        return $this;
    }
}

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

use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Data transfer object for modifying post data.
 *
 * @author Behnam Moradi
 */
class PostDTO implements Arrayable
{
    public ?string $wpSlug = null;

    public ?string $content = null;

    public PostType $type;

    public ?int $authorId = null;

    public ?int $creatorId = null;

    public PostStatus $status;

    public bool $isFeatured = false;

    public ?string $deadline = null;

    public ?array $categoryIds = null;

    public ?array $tagIds = null;

    public ?array $personaIds = null;

    public ?string $vocabularyEn = null;

    public ?string $vocabularyFa = null;

    public ?array $seo = null;

    public ?string $note = null;

    public ?string $uniqueId = null;

    public ?string $mediaUniqueId = null;

    public ?string $galleryUniqueId = null;

    public function __construct(
        public string $title,
        public string $slug,
        public PostType $postType,
        public int $mainCategory,
    ) {
        $this->type   = $postType;
        $this->status = $status ?? PostStatus::Draft;
    }

    public function toArray()
    {
        return array_filter([
            'slug'              => $this->slug,
            'wp_slug'           => $this->wpSlug,
            'content'           => $this->content,
            'type'              => $this->type->value,
            'author_id'         => $this->authorId,
            'creator_id'        => $this->creatorId,
            'title'             => $this->title,
            'status'            => $this->status->value,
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
}

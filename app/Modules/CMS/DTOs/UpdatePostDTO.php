<?php

namespace Modules\CMS\DTOs;

use Illuminate\Support\Carbon;
use Modules\CMS\Enums\PostStatus;
use Modules\CMS\Enums\PostType;

class UpdatePostDTO
{
    private string $title;

    private string $slug;
    private string $content;
    private PostType|string $type;
    private array $categories;
    private array $tags;
    private string $mainCategory;
    private PostStatus $status;

    public static function fromRequest(array $data): self
    {
        $newCreatePostDTO = new self();
        $newCreatePostDTO->title = $data['title'];
        $newCreatePostDTO->slug = $data['slug'];
        $newCreatePostDTO->content = $data['content'];
        $newCreatePostDTO->type = PostType::tryFrom($data['type']) ?? '';
        $newCreatePostDTO->categories = $data['categories'];
        $newCreatePostDTO->tags = $data['tags'];
        $newCreatePostDTO->mainCategory = $data['main_category'];
        $newCreatePostDTO->status = PostStatus::tryFrom($data['status']) ?? '';
        return $newCreatePostDTO;
    }

    public function getUpdateData(): array
    {
        return [
            'title' => $this->getTitle(),
            'slug' => $this->getSlug(),
            'content' => $this->getContent(),
            'type' => $this->getType(),
            'status' => $this->getStatus(),
        ];
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getMainCategory(): string
    {
        return $this->mainCategory;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getType(): PostType|string
    {
        return $this->type;
    }

    public function getStatus(): PostStatus|string
    {
        return $this->status;
    }
}

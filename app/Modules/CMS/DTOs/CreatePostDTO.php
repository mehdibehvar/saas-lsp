<?php

namespace App\Modules\CMS\DTOs;

use App\Core\User\Facades\UserService;
use Illuminate\Support\Carbon;
use App\Modules\CMS\Enums\PostType;

class CreatePostDTO
{
    private string $title;

    private string $slug;
    private PostType|string $type;
    private array $categories;
    private array $tags;
    private string $mainCategory;
    private array $persona_ids;
    private Carbon $deadline;
    private array|string $author_id;
    private string $note;

    public static function fromRequest(array $data): self
    {
        $newCreatePostDTO = new self();
        $newCreatePostDTO->title = $data['title'];
        $newCreatePostDTO->slug = $data['slug'];
        $newCreatePostDTO->type = PostType::tryFrom($data['type']) ?? '';
        $newCreatePostDTO->categories = $data['categories'] ?? [];
        $newCreatePostDTO->tags = $data['tags'] ?? [];
        $newCreatePostDTO->mainCategory = $data['main_category'];
        $newCreatePostDTO->persona_ids = $data['persona_ids'] ?? [];
        $newCreatePostDTO->deadline = Carbon::parse($data['deadline']);
        $newCreatePostDTO->author_id = $data['author_id'];
        $newCreatePostDTO->note = $data['note'] ?? '';
        if (!in_array($newCreatePostDTO->mainCategory, $newCreatePostDTO->categories))
            $newCreatePostDTO->categories[] = $newCreatePostDTO->mainCategory;
        return $newCreatePostDTO;
    }

    public function getCreationData(): array
    {
        return [
            'title' => $this->getTitle(),
            'slug' => $this->getSlug(),
            'type' => $this->getType(),
            'persona_ids' => $this->getPersonaIds(),
            'deadline' => $this->getDeadline(),
            'author_id' => $this->getAuthorId(),
            'note' => $this->getNote(),
            'creator_id' => $this->getCreatorId(),
            'meta' => json_encode(['is_featured' => false])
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


    public function getType(): PostType|string
    {
        return $this->type;
    }


    public function getPersonaIds(): string
    {
        return json_encode($this->persona_ids);
    }


    public function getDeadline(): Carbon
    {
        return $this->deadline;
    }

    public function getAuthorId(): array|string
    {
        return is_array($this->author_id) ? $this->author_id[0] : $this->author_id;
    }

    public function getNote(): string
    {
        return $this->note;
    }

    public function getCreatorId(): int
    {
        return UserService::user()->id;
    }
}

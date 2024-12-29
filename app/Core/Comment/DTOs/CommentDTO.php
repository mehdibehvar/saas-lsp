<?php

namespace App\Core\Comment\DTOs;

use App\Core\Comment\Enums\CommentStatus;
use App\Models\Contracts\BaseModelContract;

class CommentDTO
{
    public int $entityId;
    public string $entityType;
    public string $content;
    public CommentStatus $status;
    public string $authorEmail;
    public string $authorName;
    public ?int $authorId = null;
    public ?array $meta = null;
    public ?int $parentId = null;
    public ?string $ip = null;

    public function __construct(
        string $authorEmail,
        string $authorName,
        BaseModelContract $entity,
        string $content,
        CommentStatus $status
    ) {
        $this->authorEmail = $authorEmail;
        $this->authorName = $authorName;
        $this->entityType = $entity->getMorphClass();
        $this->entityId = $entity->id;
        $this->content = $content;
        $this->status = $status;
    }
}
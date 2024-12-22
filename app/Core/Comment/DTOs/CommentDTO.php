<?php

namespace App\Core\Comment\DTOs;

use App\Core\Comment\Enums\CommentStatus;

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
        string $entityType,
        int $entityId,
        string $content,
        CommentStatus $status
    ) {
        $this->authorEmail = $authorEmail;
        $this->authorName = $authorName;
        $this->entityType = $entityType;
        $this->entityId = $entityId;
        $this->content = $content;
        $this->status = $status;
    }
}
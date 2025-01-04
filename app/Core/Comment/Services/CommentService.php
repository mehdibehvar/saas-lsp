<?php

namespace App\Core\Comment\Services;

use App\Core\Comment\DTOs\CommentDTO;
use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Repositories\CommentRepository;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\DTOs\MediaValueObjectCollectionResponseDTO;
use App\Core\Media\Services\Contracts\MediaService;

class CommentService
{
    public function __construct(
        private CommentRepository $repository,
        private MediaService $mediaService
    )
    {
    }

    public function create(CommentDTO $DTO): Comment
    {
        return $this->repository->create([
            'entity_id' => $DTO->entityId,
            'entity_type' => $DTO->entityType,
            'author_id' => $DTO->authorId,
            'author_email' => $DTO->authorEmail,
            'author_name' => $DTO->authorName,
            'content' => $DTO->content,
            'status' => $DTO->status,
            'ip' => $DTO->ip,
            'meta' => $DTO->meta,
            'parent_id' => $DTO->parentId,
        ]);
    }

    public function addMedia(Comment $comment, string $uniqueId): MediaValueObjectCollectionResponseDTO
    {
        return $this->mediaService->assignToModel(new AssignMediaToModelDTO(
            $uniqueId,
            $comment->id,
            $comment->getMorphClass()
        ));
    }
}
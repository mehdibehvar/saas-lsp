<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services\Post\Components;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;

/**
 * Handles media management for CMS posts, including attaching files and galleries.
 * 
 * @package App\Modules\CMS\Services\Post\Components
 * @author Behnam Moradi
 */
class MediaComponent implements PostOperationComponentInterface
{
    /**
     * Create a new MediaComponent instance.
     *
     * @param MediaService $mediaService Service for handling media operations
     */
    public function __construct(
        private readonly MediaService $mediaService
    ) {
    }

    /**
     * Process media assignments for a post.
     *
     * @param PostModifyDTO $dto Data transfer object containing media information
     * @param Post|null $post The post entity to assign media to
     * @return Post The post entity with media assigned
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post
    {
        if (!$post || !$dto->getUniqueId() || !$dto->getMediaUniqueId() || !$dto->getGalleryUniqueId()) {
            return $post;
        }

        $uniqueIds = [
            $dto->getMediaUniqueId(),
            $dto->getGalleryUniqueId(),
            $dto->getUniqueId(),
        ];

        foreach ($uniqueIds as $uid) {
            if (!$uid) {
                continue;
            }

            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $uid,
                entityId: $post->getKey(),
                entityType: $post->getMorphClass()
            ));
        }

        return $post;
    }
}

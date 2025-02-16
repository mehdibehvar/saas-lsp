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

namespace App\Modules\CMS\Services\Post\Components;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;

/**
 * Handles media management for CMS posts, including attaching files and galleries.
 *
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
     * @param PostModifyDTO $dto  Data transfer object containing media information
     * @param null|Post     $post The post entity to assign media to
     *
     * @return Post The post entity with media assigned
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post
    {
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

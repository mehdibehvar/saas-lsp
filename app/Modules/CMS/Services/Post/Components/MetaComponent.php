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

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;

/**
 * Handles meta data operations for posts.
 *
 * This component manages the meta data of posts, including
 * featured status and other meta information.
 *
 * @author Behnam Moradi
 */
class MetaComponent implements PostOperationComponentInterface
{
    /**
     * Process post meta data.
     *
     * Updates the post's meta data with new values from the DTO,
     * preserving existing meta data that isn't being updated.
     *
     * @param PostModifyDTO $dto  The data transfer object containing post data
     * @param null|Post     $post The post entity to process
     *
     * @return Post The processed post entity with updated meta data
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post
    {
        if (!$post) {
            return $post;
        }

        // Get existing meta data or initialize empty array
        $meta = $post->meta ?? [];

        // Update is_featured in meta if provided
        if (null !== $dto->getIsFeatured()) {
            $meta['is_featured'] = $dto->getIsFeatured();
        }

        // Update post's meta
        $post->meta = $meta;
        $post->save();

        return $post;
    }
}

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

namespace App\Modules\CMS\Services;

use App\Modules\CMS\DTOs\PostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Services\Post\PostOperationFactory;

/**
 * Service for handling post operations.
 *
 * This service acts as a facade for post operations, delegating the actual
 * work to appropriate strategies through the PostOperationFactory.
 *
 * @author Behnam Moradi
 */
class PostService
{
    /**
     * Create a new PostService instance.
     *
     * @param PostOperationFactory $factory The factory for creating post operations
     */
    public function __construct(
        private readonly PostOperationFactory $factory
    ) {
    }

    /**
     * Create a new post.
     *
     * @param PostDTO $dto The data transfer object containing post data
     *
     * @return Post The created post
     */
    public function create(PostDTO $dto): Post
    {
        $operation = $this->factory->createPostOperation();

        return $operation->execute($dto);
    }

    /**
     * Update an existing post.
     *
     * @param PostDTO   $dto          The data transfer object containing post data
     * @param int       $id           The ID of the post to update
     * @param null|Post $existingPost The existing post instance (optional)
     *
     * @return Post The updated post
     */
    public function update(PostDTO $dto, int $id, ?Post $existingPost = null): Post
    {
        $operation = $this->factory->updatePostOperation();

        return $operation->execute($dto, $id, $existingPost);
    }
}

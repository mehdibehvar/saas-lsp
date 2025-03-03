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

use App\Modules\CMS\DTOs\PostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Events\Posts\PostPublished;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

/**
 * Handles persistence operations for posts.
 *
 * This component is responsible for creating and updating posts
 * in the database using the post repository.
 *
 * @author Behnam Moradi
 */
class PersistenceComponent implements PostOperationComponentInterface
{
    /**
     * Create a new PersistenceComponent instance.
     *
     * @param PostRepository $repository The repository for post operations
     */
    public function __construct(
        private readonly PostRepository $repository
    ) {
    }

    /**
     * Process post persistence operations.
     *
     * Creates a new post or updates an existing one based on the provided data.
     * Excludes is_featured from persistence as it's handled by MetaComponent.
     *
     * @param PostDTO   $dto  The data transfer object containing post data
     * @param null|Post $post The post entity to process
     *
     * @return Post The created or updated post entity
     */
    public function process(PostDTO $dto, ?Post $post = null): Post
    {
        $dto  = $this->handlePublishedStatus($dto, $post);
        $data = $dto->toArray();

        // Remove is_featured as it's handled by MetaComponent
        unset($data['is_featured']);

        if ($post) {
            return $this->repository->update($data, $post->id);
        }

        return $this->repository->create($data);
    }

    /**
     * Handle the published status of a post and set published_at timestamp if needed.
     *
     * @param PostDTO   $dto  The data transfer object containing post data
     * @param null|Post $post The post entity to process
     *
     * @return PostDTO The processed DTO with updated published_at timestamp if needed
     */
    private function handlePublishedStatus(PostDTO $dto, ?Post $post = null): PostDTO
    {
        // If creating a new post with Published status, set published_at to current time
        if (PostStatus::Published === $dto->status && !$post) {
            $dto->publishedAt = now();
        }

        // If updating an existing post and changing its status to Published, set published_at and dispatch event
        if (PostStatus::Published === $dto->status && $post && $post->status !== PostStatus::Published->value) {
            $dto->publishedAt = now();
            Event::dispatch(new PostPublished($post, Auth::user()));
        }

        return $dto;
    }
}

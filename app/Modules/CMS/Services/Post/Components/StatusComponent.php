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
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

/**
 * Handles status-related operations for posts.
 *
 * This component is responsible for managing post status changes,
 * including setting publication dates and dispatching events when
 * a post is published.
 *
 * @author Behnam Moradi
 */
class StatusComponent implements PostOperationComponentInterface
{
    /**
     * Process post status operations.
     *
     * Updates post status and handles publication-related logic when
     * a post transitions to the Published status.
     *
     * @param PostDTO   $dto  The data transfer object containing post data
     * @param null|Post $post The post entity to process
     *
     * @return Post The processed post entity
     */
    public function process(PostDTO $dto, ?Post $post = null): Post
    {
        // Skip if post is null or status is not set in DTO
        if (!$post || !isset($dto->status)) {
            return $post;
        }

        // Get original status from DTO (set by UpdatePostStrategy)
        $originalStatus = $dto->originalStatus;

        // Update the post status
        $post->status = $dto->status;

        // Set published_at timestamp when transitioning to Published status
        if (PostStatus::Published !== $originalStatus
            && PostStatus::Published === $post->status
        ) {
            $post->published_at = now();
        }

        // Save the post with updated status
        $post->save();

        // Dispatch PostPublished event when transitioning to Published status
        if (PostStatus::Published === $post->status
            && (PostStatus::Published !== $originalStatus)
        ) {
            Event::dispatch(new PostPublished($post, Auth::user()));
        }

        return $post;
    }
}

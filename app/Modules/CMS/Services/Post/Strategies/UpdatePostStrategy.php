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

namespace App\Modules\CMS\Services\Post\Strategies;

use App\Modules\CMS\DTOs\PostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;
use App\Modules\CMS\Services\Post\Contracts\PostOperationInterface;
use Illuminate\Support\Facades\DB;

/**
 * Strategy for updating existing posts.
 *
 * This strategy orchestrates the update of existing posts by executing
 * a series of components in a transaction.
 *
 * @author Behnam Moradi
 */
class UpdatePostStrategy implements PostOperationInterface
{
    /**
     * Create a new UpdatePostStrategy instance.
     *
     * @param PostOperationComponentInterface[] $components
     * @param PostRepository                    $repository The repository for post operations
     */
    public function __construct(
        private readonly array $components,
        private readonly PostRepository $repository
    ) {
    }

    /**
     * Execute the post update strategy.
     *
     * Retrieves the existing post and runs all components in a database
     * transaction to ensure atomic update of the post and its related data.
     *
     * @param PostDTO  $dto The data transfer object containing post data
     * @param null|int $id  The ID of the post to update
     *
     * @return Post The updated post
     */
    public function execute(PostDTO $dto, ?int $id = null): Post
    {
        // Fetch the post and its original status before starting the transaction
        $post           = $this->repository->find($id);
        $originalStatus = $post->status;

        // Store the original status in the DTO for use by components
        $dto->originalStatus = $originalStatus;

        return DB::transaction(function () use ($dto, $post) {
            foreach ($this->components as $component) {
                $post = $component->process($dto, $post);
            }

            return $post;
        });
    }
}

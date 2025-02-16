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

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;
use App\Modules\CMS\Services\Post\Contracts\PostOperationInterface;
use Illuminate\Support\Facades\DB;

/**
 * Strategy for creating new posts.
 *
 * This strategy orchestrates the creation of new posts by executing
 * a series of components in a transaction.
 *
 * @author Behnam Moradi
 */
class CreatePostStrategy implements PostOperationInterface
{
    /**
     * Create a new CreatePostStrategy instance.
     *
     * @param PostOperationComponentInterface[] $components Array of components to process the post creation
     */
    public function __construct(
        private readonly array $components
    ) {
    }

    /**
     * Execute the post creation strategy.
     *
     * Runs all components in a database transaction to ensure
     * atomic creation of the post and its related data.
     *
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param null|int      $id  Unused in creation strategy
     *
     * @return Post The newly created post
     */
    public function execute(PostModifyDTO $dto, ?int $id = null): Post
    {
        return DB::transaction(function () use ($dto) {
            $post = null;

            foreach ($this->components as $component) {
                $post = $component->process($dto, $post);
            }

            return $post;
        });
    }
}

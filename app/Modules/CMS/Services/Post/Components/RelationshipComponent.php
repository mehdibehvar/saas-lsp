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

use App\Core\Term\Repositories\TermRepository;
use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;

/**
 * Handles relationship operations for posts.
 *
 * This component manages the relationships between posts and their
 * associated terms (categories, tags) using the term repository.
 *
 * @author Behnam Moradi
 */
class RelationshipComponent implements PostOperationComponentInterface
{
    /**
     * Create a new RelationshipComponent instance.
     *
     * @param TermRepository $termRepository The repository for term operations
     */
    public function __construct(
        private readonly TermRepository $termRepository
    ) {
    }

    /**
     * Process post relationships.
     *
     * Syncs the post's relationships with categories and tags
     * using the term repository.
     *
     * @param PostModifyDTO $dto  The data transfer object containing post data
     * @param null|Post     $post The post entity to process
     *
     * @return Post The processed post entity with updated relationships
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post
    {
        if (!$post) {
            return $post;
        }

        if (null !== $dto->getCategoryIds() || null !== $dto->getTagIds()) {
            // Comment below: For hint on standard relationship usage.
            // $post->categories()->sync($dto->getCategoryIds());
            $this->termRepository->syncTerms(
                $post,
                $dto->getTagIds()      ?? [],
                $dto->getCategoryIds() ?? [],
                $dto->getMainCategory()
            );
        }

        if (null !== $dto->getPersonaIds()) {
            $post->personas()->sync($dto->getPersonaIds());
        }

        return $post;
    }
}

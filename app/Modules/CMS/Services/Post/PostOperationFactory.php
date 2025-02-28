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

namespace App\Modules\CMS\Services\Post;

use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Services\Post\Components\EventComponent;
use App\Modules\CMS\Services\Post\Components\MediaComponent;
use App\Modules\CMS\Services\Post\Components\MetaComponent;
use App\Modules\CMS\Services\Post\Components\PersistenceComponent;
use App\Modules\CMS\Services\Post\Components\RelationshipComponent;
use App\Modules\CMS\Services\Post\Components\StatusComponent;
use App\Modules\CMS\Services\Post\Contracts\PostOperationInterface;
use App\Modules\CMS\Services\Post\Strategies\CreatePostStrategy;
use App\Modules\CMS\Services\Post\Strategies\UpdatePostStrategy;

/**
 * Factory for creating post operation strategies.
 *
 * This factory is responsible for creating the appropriate post operation
 * strategy (create or update) and initializing all required components.
 *
 * @author Behnam Moradi
 */
class PostOperationFactory
{
    /**
     * Create a new PostOperationFactory instance.
     *
     * @param PostRepository $repository     The repository for post operations
     * @param TermRepository $termRepository The repository for term operations
     * @param MediaService   $mediaService   The service for media operations
     */
    public function __construct(
        private readonly PostRepository $repository,
        private readonly TermRepository $termRepository,
        private readonly MediaService $mediaService
    ) {
    }

    /**
     * Create a post operation strategy for creating new posts.
     *
     * @return PostOperationInterface The create post operation strategy
     */
    public function createPostOperation(): PostOperationInterface
    {
        return new CreatePostStrategy($this->createComponents());
    }

    /**
     * Create a post operation strategy for updating existing posts.
     *
     * @return PostOperationInterface The update post operation strategy
     */
    public function updatePostOperation(): PostOperationInterface
    {
        return new UpdatePostStrategy($this->createComponents(), $this->repository);
    }

    /**
     * Create an array of components required for post operations.
     *
     * @return array The array of components
     */
    private function createComponents(): array
    {
        return [
            new PersistenceComponent($this->repository),
            new RelationshipComponent($this->termRepository),
            new MetaComponent(),
            new MediaComponent($this->mediaService),
            new StatusComponent(),
            new EventComponent(),
        ];
    }
}

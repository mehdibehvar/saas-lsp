<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services\Post;

use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Services\Post\Components\EventComponent;
use App\Modules\CMS\Services\Post\Components\MediaComponent;
use App\Modules\CMS\Services\Post\Components\MetaComponent;
use App\Modules\CMS\Services\Post\Components\PersistenceComponent;
use App\Modules\CMS\Services\Post\Components\RelationshipComponent;
use App\Modules\CMS\Services\Post\Contracts\PostOperationInterface;
use App\Modules\CMS\Services\Post\Strategies\CreatePostStrategy;
use App\Modules\CMS\Services\Post\Strategies\UpdatePostStrategy;

/**
 * Factory for creating post operation strategies.
 * 
 * This factory is responsible for creating the appropriate post operation
 * strategy (create or update) and initializing all required components.
 *
 * @package App\Modules\CMS\Services\Post
 * @author Behnam Moradi
 */
class PostOperationFactory
{
    /**
     * Create a new PostOperationFactory instance.
     *
     * @param PostRepository $repository The repository for post operations
     * @param TermRepository $termRepository The repository for term operations
     * @param MediaService $mediaService The service for media operations
     */
    public function __construct(
        private readonly PostRepository $repository,
        private readonly TermRepository $termRepository,
        private readonly MediaService $mediaService
    ) {
    }

    /**
     * Create a post operation strategy based on the presence of an ID.
     *
     * If an ID is provided, returns an update strategy, otherwise
     * returns a create strategy.
     *
     * @param int|null $id The ID of the post to update, null for create
     * @return PostOperationInterface The appropriate post operation strategy
     */
    public function createOperation(?int $id = null): PostOperationInterface
    {
        $components = $this->createComponents();

        return $id === null
            ? new CreatePostStrategy($components)
            : new UpdatePostStrategy($components, $this->repository);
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
            new EventComponent(),
        ];
    }
}

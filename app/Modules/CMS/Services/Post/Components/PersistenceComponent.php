<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services\Post\Components;

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Services\Post\Components\Contracts\PostOperationComponentInterface;

/**
 * Handles persistence operations for posts.
 * 
 * This component is responsible for creating and updating posts
 * in the database using the post repository.
 *
 * @package App\Modules\CMS\Services\Post\Components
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
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param Post|null $post The post entity to process
     * @return Post The created or updated post entity
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post
    {
        $data = $dto->toArray();
        
        // Remove is_featured as it's handled by MetaComponent
        unset($data['is_featured']);

        if ($post) {
            return $this->repository->update($data, $post->id);
        }

        return $this->repository->create($data);
    }
}

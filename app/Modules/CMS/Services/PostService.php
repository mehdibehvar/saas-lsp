<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services;

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Services\Post\PostOperationFactory;

/**
 * Service for handling post operations.
 * 
 * This service acts as a facade for post operations, delegating the actual
 * work to appropriate strategies through the PostOperationFactory.
 *
 * @package App\Modules\CMS\Services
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
     * Handle post creation or update operations.
     *
     * Creates or updates a post based on whether an ID is provided,
     * using the appropriate operation strategy.
     *
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param int|null $id The ID of the post to update, null for create
     * @return Post The created or updated post
     */
    public function handle(PostModifyDTO $dto, ?int $id = null): Post
    {
        $operation = $this->factory->createOperation($id);
        
        return $operation->execute($dto, $id);
    }
}

<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services\Post\Strategies;

use App\Modules\CMS\DTOs\PostModifyDTO;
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
 * @package App\Modules\CMS\Services\Post\Strategies
 * @author Behnam Moradi
 */
class UpdatePostStrategy implements PostOperationInterface
{
    /**
     * Create a new UpdatePostStrategy instance.
     * 
     * @param PostOperationComponentInterface[] $components
     * @param PostRepository $repository The repository for post operations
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
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param int|null $id The ID of the post to update
     * @return Post The updated post
     */
    public function execute(PostModifyDTO $dto, ?int $id = null): Post
    {
        return DB::transaction(function () use ($dto, $id) {
            $post = $this->repository->find($id);
            
            foreach ($this->components as $component) {
                $post = $component->process($dto, $post);
            }

            return $post;
        });
    }
}

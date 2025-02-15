<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services\Post\Components\Contracts;

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;

/**
 * Interface for post operation components in the CMS module.
 * 
 * Defines the contract for components that process specific aspects of post operations.
 *
 * @package App\Modules\CMS\Services\Post\Components\Contracts
 * @author Behnam Moradi
 */
interface PostOperationComponentInterface
{
    /**
     * Process a specific aspect of post operation.
     *
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param Post|null $post The post entity to process
     * @return Post The processed post entity
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post;
}

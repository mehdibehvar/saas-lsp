<?php

declare(strict_types=1);

namespace App\Modules\CMS\Services\Post\Contracts;

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;

/**
 * Interface for post operations in the CMS module.
 *
 * @package App\Modules\CMS\Services\Post\Contracts
 * @author Behnam Moradi
 */
interface PostOperationInterface
{
    /**
     * Execute a post operation.
     *
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param int|null $id The ID of the post for update operations, null for create
     * @return Post The processed post entity
     */
    public function execute(PostModifyDTO $dto, ?int $id = null): Post;
}

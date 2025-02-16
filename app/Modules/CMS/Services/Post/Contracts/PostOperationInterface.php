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

namespace App\Modules\CMS\Services\Post\Contracts;

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;

/**
 * Interface for post operations in the CMS module.
 *
 * @author Behnam Moradi
 */
interface PostOperationInterface
{
    /**
     * Execute a post operation.
     *
     * @param PostModifyDTO $dto The data transfer object containing post data
     * @param null|int      $id  The ID of the post for update operations, null for create
     *
     * @return Post The processed post entity
     */
    public function execute(PostModifyDTO $dto, ?int $id = null): Post;
}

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

namespace App\Modules\CMS\Services\Post\Components\Contracts;

use App\Modules\CMS\DTOs\PostModifyDTO;
use App\Modules\CMS\Entities\Post;

/**
 * Interface for post operation components in the CMS module.
 *
 * Defines the contract for components that process specific aspects of post operations.
 *
 * @author Behnam Moradi
 */
interface PostOperationComponentInterface
{
    /**
     * Process a specific aspect of post operation.
     *
     * @param PostModifyDTO $dto  The data transfer object containing post data
     * @param null|Post     $post The post entity to process
     *
     * @return Post The processed post entity
     */
    public function process(PostModifyDTO $dto, ?Post $post = null): Post;
}

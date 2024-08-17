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

namespace App\Modules\CMS\Repositories;

use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;

class TerminologyRepository extends PostRepository
{
    /**
     * Applying the post condition of the type of terminology and its verified status.
     */
    public function terminology(): self
    {
        return $this
            ->where('type', '=', PostType::Terminology)
            ->where('status', '=', PostStatus::Verified)
        ;
    }
}

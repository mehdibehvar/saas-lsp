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

namespace App\Modules\OKB\DTOs;

use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;

class OKBTopicDTO
{
    public ?BaseModelContract $entity;

    public ?bool $isPublic = true;

    public function __construct(
        public User $creator,
        public int $categoryId,
        public int $superTypeId,
        public string $title,
        public string $content,
    ) {
    }
}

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

namespace App\Modules\CMS\Events\Posts;

use App\Core\General\Contracts\Events\BaseBusinessEvent;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Post;

class PostUpdated extends BaseBusinessEvent
{
    use PostCustomVariables;
    use PostAvailableUsers;

    public function __construct(
        public Post $post,
        public readonly int $userId,
        public readonly array $originalAttributes
    ) {
    }

    public static function toPersian(): string
    {
        return 'پست بروز شد';
    }

    public static function entityVarName(): string
    {
        return 'post';
    }
}

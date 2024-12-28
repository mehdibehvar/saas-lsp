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

use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Services\BusinessEvent\TargetUserItem;

trait PostAvailableUsers
{
    public static function targetUsers(): AvailableUsersContract
    {
        return parent::targetUsers()
            ->addTargetUserItem(
                'cms_posts',
                new TargetUserItem(
                    'نویسنده پست',
                    static function (self $event) {
                        return $event->author;
                    }
                )
            )
        ;
    }
}

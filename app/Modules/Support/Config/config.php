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

use App\Core\Persona\Entities\Persona;
use App\Modules\LMS\Product\Entities\ProductItem;

return [
    'name'      => 'Support',
    'model_map' => [
        'personas' => [
            'model'    => Persona::class,
            'route'    => 'core.persona.edit',
            'property' => 'name',
        ],
        'lms_product_items' => [
            'model'    => ProductItem::class,
            'route'    => 'course.item',
            'property' => 'title',
        ],
    ],
    'notification_delay'            => env('SUPPORT_NOTIFICATION_DELAY', 3),
    'default_community_users_count' => 5,
];

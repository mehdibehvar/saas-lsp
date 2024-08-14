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

return [
    'default_avatar_url' => env('WORKFLOW_DEFAULT_AVATAR_URL', 'resources/assets/img/7l-robot-light.png'),
    'timeline'           => [
        'tasks' => [
            'limit' => env('WORKFLOW_TIMELINE_TASKS_LIMIT', 5),
        ],
    ],

    'screen' => [
        'pagination' => [
            'per_page' => env('WORKFLOW_SCREEN_PAGINATION_PER_PAGE', 20),
        ],
    ],

    'workflow_export_disable_download_hour' => env('WORKFLOW_EXPORT_DISABLE_DOWNLOAD_HOUR', 12)
];

<?php

return [
    'default_avatar_url' => env('WORKFLOW_DEFAULT_AVATAR_URL', 'resources/assets/img/7l-robot-light.png'),
    'timeline' => [
        'tasks' => [
            'limit' => env('WORKFLOW_TIMELINE_TASKS_LIMIT', 5),
        ],
    ]
];

<?php

use App\Core\BPMS\Actions\ChangeStateTask;
use App\Core\BPMS\Actions\CreateTask;

return [
    'map' => [
        'create_task' => [
            'to_persian' => 'یک تسک از این فرایند ایجاد شود',
            'namespace' => CreateTask::class
        ],
        'change_state_task' => [
            'to_persian' => 'تسک به این مرحله انتقال یابد',
            'namespace' => ChangeStateTask::class
        ],
    ],
];

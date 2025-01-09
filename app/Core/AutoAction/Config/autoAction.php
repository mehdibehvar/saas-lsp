<?php

use App\Core\BPMS\Actions\ChangeStateTask;
use App\Core\BPMS\Actions\CreateTaskAction;

return [
    'map' => [
        'create_task' => [
            'to_persian' => 'یک تسک از این فرایند ایجاد شود',
            'namespace' => CreateTaskAction::class
        ],
        'change_state_task' => [
            'to_persian' => 'تسک به این مرحله انتقال یابد',
            'namespace' => ChangeStateTask::class
        ],
    ],
];

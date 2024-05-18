<?php

return [
    'logs' => [
        'enabled' => env('AMW_SCANNER_LOGS_ENABLED', true),
        'path' => env('AMW_SCANNER_LOG_PATH', storage_path('logs/amwscanner'))
    ],
];

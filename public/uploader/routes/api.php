<?php

return [

    // Upload file
    [
        'route' => [
            'POST', '/', [\App\Http\Controllers\FileController::class, 'upload'],
        ],
    ],

    // For progress uploading.
    // Fixed cross access.
    [
        'route' => [
            'OPTIONS', '/', [\App\Http\Controllers\CrossAccessController::class, 'options'],
        ],
    ],

];

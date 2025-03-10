<?php

use App\Core\Media\Enums\MediaDefaultsEnum;

return [
    'defaults' => [
        'pdf' => MediaDefaultsEnum::PDF->value,
        'zip' => MediaDefaultsEnum::ZIP->value,
        'rar' => MediaDefaultsEnum::RAR->value,
        'mp3' => MediaDefaultsEnum::MP3->value,
        'mp4' => MediaDefaultsEnum::MP4->value,
        'default' => MediaDefaultsEnum::IMAGE512x512->value,
    ],
];

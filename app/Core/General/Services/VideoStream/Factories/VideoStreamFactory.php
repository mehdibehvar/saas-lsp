<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\VideoStream;
use App\Core\Platform\Entities\Setting;

class VideoStreamFactory
{
    public static function create(): VideoStream
    {
        $streamProvider = Setting::query()->where('key', '_env_video_streaming_provider')->first()?->value;

        return match ($streamProvider){
            'kavimo' => new KavimoStreamerFactory(),
            'arvan' => new ArvanCloudStreamerFactory(),
        };
    }
}

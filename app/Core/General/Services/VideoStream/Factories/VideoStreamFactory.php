<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\VideoStream;

class VideoStreamFactory
{
    public static function create(): VideoStream
    {
        $streamProvider = \setting('_env_video_streaming_provider');

        return match ($streamProvider){
            'kavimo' => new KavimoStreamerFactory(),
            'arvan' => new ArvanCloudStreamerFactory(),
        };
    }
}

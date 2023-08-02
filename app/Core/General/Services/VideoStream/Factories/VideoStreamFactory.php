<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\VideoStream;

class VideoStreamFactory
{
    public static function create(): VideoStream
    {
        $selectedProvider = config('services.video_streaming.provider'); // Read the provider from the configuration
        if ($selectedProvider === 'arvancloud') {
            return new ArvanCloudStreamerFactory();
        } else if ($selectedProvider === 'kavimo') {
            return new KavimoStreamerFactory();
        } else {
            // Throw an exception or handle the default case accordingly
        }
    }
}

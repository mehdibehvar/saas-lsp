<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\VideoStream;

class ArvanCloudStreamerFactory extends VideoStream
{

    protected function createStreamer(): VideoStreamProviderInterface
    {
        return new ArvanCloudStreamer();
    }
}

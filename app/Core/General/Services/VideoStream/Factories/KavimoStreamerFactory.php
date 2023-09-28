<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\VideoStream;

class KavimoStreamerFactory extends VideoStream
{

    protected function createStreamer(): VideoStreamProviderInterface
    {
        return new KavimoStreamer();
    }
}

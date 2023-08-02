<?php

namespace App\Core\General\Services\VideoStream;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\Factories\VideoStreamFactory;

class VideoStream
{
    public function show(string $mediaId)
    {
        $streamer = $this->createStreamer();
        $streamer->show($mediaId);
    }

    protected function createStreamer(): VideoStreamProviderInterface
    {
        $factory = VideoStreamFactory::create();
        return $factory->createStreamer();
    }
}

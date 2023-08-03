<?php

namespace App\Core\General\Services\VideoStream;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\Factories\VideoStreamFactory;

class VideoStream
{

    public VideoStreamProviderInterface $streamer;

    public function __construct()
    {
        $this->streamer = $this->createStreamer();
    }


    protected function createStreamer(): VideoStreamProviderInterface
    {
        $factory = VideoStreamFactory::create();
        return $factory->createStreamer();
    }

    public function getChannels(int $page = null, $perPage = null)
    {
        return $this->streamer->getChannels($page, $perPage);
    }

    public function createChannel(string $name, string $description = null, array $payload = null)
    {
        return $this->streamer->createChannel($name, $description, $payload);
    }

    public function createVideo(string $channelId, string $title,array $payload = null)
    {
        return $this->streamer->createVideo($channelId, $title, $payload);
    }

    public function getVideos(string $channelId)
    {
        return $this->streamer->getVideos($channelId);
    }

    public function getVideo(string $videoId)
    {
        return $this->streamer->getVideo($videoId);
    }

}

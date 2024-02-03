<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\General\Services\VideoStream;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\DTOs\CreateVideoDto;
use App\Core\General\Services\VideoStream\Factories\VideoStreamFactory;

class VideoStream
{
    public VideoStreamProviderInterface $streamer;

    public function __construct()
    {
        $this->streamer = $this->createStreamer();
    }

    public function getChannels(int $page = null, ?int $perPage = null): ?array
    {
        return $this->streamer->getChannels($page, $perPage);
    }

    public function getChannel($channelId): ?array
    {
        return $this->streamer->getChannel($channelId);
    }

    public function createChannel(string $name, ?string $description = null, ?array $payload = null): ?array
    {
        return $this->streamer->createChannel($name, $description, $payload);
    }

    public function updateChannel(string $channelId, string $name, ?string $description = null, ?array $payload = null): ?array
    {
        return $this->streamer->updateChannel($channelId, $name, $description, $payload);
    }

    public function deleteChannel($channelId): bool
    {
        return $this->streamer->deleteChannel($channelId);
    }

    public function getVideos(string $channelId, ?int $page = null, ?int $perPage = null): ?array
    {
        return $this->streamer->getVideos($channelId, $page, $perPage);
    }

    public function getVideo(string $videoId): ?array
    {
        return $this->streamer->getVideo($videoId);
    }

    public function createVideo(string $channelId, string $title, string $url, ?array $payload = null): ?CreateVideoDto
    {
        return $this->streamer->createVideo($channelId, $title, $url, $payload);
    }

    public function updateVideo(string $videoId, string $title, ?string $description = null): ?array
    {
        return $this->streamer->updateVideo($videoId, $title, $description);
    }

    public function deleteVideo(string $videoId): bool
    {
        return $this->streamer->deleteVideo($videoId);
    }

    public function getVideoPlayerScript(string $videoId): ?string
    {
        return $this->streamer->getVideoPlayerScript($videoId);
    }

    protected function createStreamer(): VideoStreamProviderInterface
    {
        $factory = VideoStreamFactory::create();

        return $factory->createStreamer();
    }
}

<?php

namespace App\Core\General\Services\VideoStream\Contracts;

interface VideoStreamProviderInterface
{
    public function apiKey(): string;

    public function request(string $httpVerb, string $uri, array $data = []);

    public function get(string $uri, array $data = []);

    public function post(string $uri, array $data = []);

    public function patch(string $uri, array $data=[]);

    public function delete(string $uri , array $data=[]);

    public function succeed($result): bool;

    public function getChannels();

    public function getChannel(string $channelId);

    public function createChannel(array $data);

    public function updateChannel(string $channelId, array $data);

    public function deleteChannel(string $channelId): bool;

    public function getVideos(string $channelId);

    public function getVideo(string $videoId);

    public function updateVideo(string $videoId, $title, $description = null);

    public function deleteVideo(string $videoId): bool;
}

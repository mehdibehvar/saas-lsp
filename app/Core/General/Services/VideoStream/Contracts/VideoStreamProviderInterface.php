<?php

namespace App\Core\General\Services\VideoStream\Contracts;

interface VideoStreamProviderInterface
{
    public function apiKey(): string;

    public function request(string $httpVerb, string $uri, array $data = []);

    public function get(string $uri, array $data = []);

    public function post(string $uri, array $data = []);

    public function patch(string $uri, array $data = []);

    public function delete(string $uri, array $data = []);

    public function succeed($result): bool;

    public function getChannels(int $page = null, $perPage = null);

    public function getChannel(string $channelId);

    public function createChannel(string $name, string $description = null, array $payload = null);

    public function updateChannel(string $channelId, string $name, string $description = null, array $payload = null);

    public function deleteChannel(string $channelId): bool;

    public function createVideo(string $channelId, string $title, string $url, $payload = null);

    public function getVideos(string $channelId,int $page = null, $perPage = null);

    public function getVideo(string $videoId);

    public function updateVideo(string $videoId, $title, $description = null);

    public function deleteVideo(string $videoId): bool;

    public function getVideoPlayerScript(string $videoId);
}

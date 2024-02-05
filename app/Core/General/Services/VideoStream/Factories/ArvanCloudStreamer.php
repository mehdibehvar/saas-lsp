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

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\DTOs\ArvanCloudChannelCollectionDTO;
use App\Core\General\Services\VideoStream\DTOs\ArvanCloudVideoCollectionDTO;
use App\Core\General\Services\VideoStream\DTOs\CreateVideoDto;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class ArvanCloudStreamer implements VideoStreamProviderInterface
{
    public function apiKey(): string
    {
        return config('services.video_streaming.api_key');
    }

    public function request(string $httpVerb, string $uri, array $data = []): Response
    {
        $uri  = trim($uri, '/');
        $http = Http::retry(config('streaming.retry'), config('streaming.sleep-milliseconds'))->withHeaders([
            'Content-Type'  => 'application/json',
            'Authorization' => $this->apiKey(),
        ]);
        $url = "https://napi.arvancloud.ir/vod/2.0/{$uri}";
        if (0 === \count($data) || null === $data) {
            return $http->{$httpVerb}($url);
        }

        return $http->{$httpVerb}($url, $data);
    }

    public function get(string $uri, array $data = []): Response
    {
        return $this->request('get', $uri, $data);
    }

    public function post(string $uri, array $data = []): Response
    {
        return $this->request('post', $uri, $data);
    }

    public function patch(string $uri, array $data = []): Response
    {
        return $this->request('patch', $uri, $data);
    }

    public function delete(string $uri, array $data = []): Response
    {
        return $this->request('delete', $uri, $data);
    }

    public function succeed($result): bool
    {
        return $result->successful();
    }

    public function getChannels(?int $page = null, ?int $perPage = null): ?array
    {
        $queryString = '?';
        $data        = [];
        if (null !== $page) {
            $data['page'] = $page;
        }
        if (null !== $perPage) {
            $data['per_page'] = $perPage;
        }
        $queryString .= http_build_query($data);
        $result = $this->get('channels' . $queryString);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudChannelCollectionDTO::collection($result->json());

        return $jsonData->getCollectionData();
    }

    public function getChannel(string $channelId): ?array
    {
        $result = $this->get('channels/' . $channelId);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudChannelCollectionDTO::make($result->json());

        return $jsonData->getMakeData();
    }

    public function createChannel(string $name, string $description = null, array $payload = null): ?array
    {
        $data['title'] = $name;
        if (null !== $description) {
            $data['description'] = $description;
        }
        if (null !== $payload) {
            $data = array_merge($data, $payload);
        }

        $result = $this->post('channels', $data);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudChannelCollectionDTO::make($result->json());

        return $jsonData->getMakeData();
    }

    public function updateChannel(string $channelId, string $name, ?string $description = null, ?array $payload = null): ?array
    {
        $data['title'] = $name;
        if (null !== $description) {
            $data['description'] = $description;
        }
        if (null !== $payload) {
            $data = array_merge($data, $payload);
        }

        $result = $this->patch('channels/' . $channelId, $data);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudChannelCollectionDTO::make($result->json());

        return $jsonData->getMakeData();
    }

    public function deleteChannel(string $channelId): bool
    {
        $result = $this->delete('channels/' . $channelId);
        if (!$this->succeed($result)) {
            return false;
        }

        return true;
    }

    public function getVideos(string $channelId, int $page = null, $perPage = null): ?array
    {
        $queryString = '?';
        $data        = [];
        if (null !== $page) {
            $data['page'] = $page;
        }
        if (null !== $perPage) {
            $data['per_page'] = $perPage;
        }
        $queryString .= http_build_query($data);
        $result = $this->get('channels/' . $channelId . '/videos' . $queryString);
        if (!$this->succeed($result)) {
            return [];
        }

        $jsonData = ArvanCloudVideoCollectionDTO::collection($result->json());

        return $jsonData->getCollectionData();
    }

    public function getVideo(string $videoId): ?array
    {
        $result = $this->get('videos/' . $videoId);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudVideoCollectionDTO::make($result->json());

        return $jsonData->getMakeData();
    }

    public function createVideo(string $channelId, string $title, string $url, $payload = null): ?CreateVideoDto
    {
        $data['title']        = $title;
        $data['video_url']    = $url;
        $data['convert_mode'] = config('services.video_streaming_arvan.convert_mode');
        if (null !== $payload) {
            $data = array_merge($data, $payload);
        }

        $createVideoDto = new CreateVideoDto();

        $result = $this->post('channels/' . $channelId . '/videos', $data);
        if (!$this->succeed($result)) {
            $createVideoDto->setStatusCode($result->status());
            return $createVideoDto;
        }

        $data           = $result->json()['data'] ?? [];
        if(!isset($data['id']) || null === $data['id']){
            $createVideoDto->setStatusCode(SymfonyResponse::HTTP_BAD_REQUEST);
            $createVideoDto->setError('ویدیو در سرویس استریم ساخته نشد');
            return $createVideoDto;
        }
        $createVideoDto->setStatusCode(SymfonyResponse::HTTP_CREATED);
        $createVideoDto->setVideoId($data['id'] ?? null);
        $createVideoDto->setTitle($data['title'] ?? null);
        $createVideoDto->setUserId($data['user_id'] ?? null);

        return $createVideoDto;
    }

    public function updateVideo(string $videoId, $title, ?string $description = null): ?array
    {
        $data          = [];
        $data['title'] = $title;
        if (null !== $description) {
            $data['description'] = $description;
        }
        $result = $this->patch('videos/' . $videoId, $data);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudVideoCollectionDTO::make($result->json());

        return $jsonData->getMakeData();
    }

    public function deleteVideo(string $videoId): bool
    {
        $result = $this->delete('videos/' . $videoId);
        if (!$this->succeed($result)) {
            return false;
        }

        return true;
    }

    public function getVideoPlayerScript(string $videoId): ?string
    {
        $result = $this->getVideo($videoId);
        if (!isset($result['data']['player_url'])) {
            return null;
        }
        $config = explode('config=', $result['data']['player_url'])[1];

        return '<div id="r1p_container" style="width:100% !important;">
    <div id="r1p" class="arvanplayer vjs-16-9" config="' . $config . '"></div></div>';
    }
}

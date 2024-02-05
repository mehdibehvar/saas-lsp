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
use App\Core\General\Services\VideoStream\DTOs\CreateVideoDto;
use App\Core\General\Services\VideoStream\DTOs\KavimoChannelCollectionDTO;
use App\Core\General\Services\VideoStream\DTOs\KavimoVideoCollectionDTO;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class KavimoStreamer implements VideoStreamProviderInterface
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
        $url = "https://stream.7learn.com/api/v1/{$uri}/?access-token=" . $this->apiKey();
        if (0 === \count($data) || null === $data) {
            return $http->{$httpVerb}($url);
        }

        return $http->{$httpVerb}($url, $data);
    }

    public function get(string $uri, array $data = []): Response
    {
        return $this->request('GET', $uri, $data);
    }

    public function post(string $uri, array $data = []): Response
    {
        return $this->request('POST', $uri, $data);
    }

    public function patch(string $uri, array $data = []): Response
    {
        return $this->request('PATCH', $uri, $data);
    }

    public function delete(string $uri, array $data = []): Response
    {
        return $this->request('DELETE', $uri, $data);
    }

    public function succeed($result): bool
    {
        return $result->successful();
    }

    public function getChannels(?int $page = null,?int $perPage = null): ?array
    {
        $result = $this->post('projects');
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = KavimoChannelCollectionDTO::collection($result->json());

        return $jsonData->getCollectionData();
    }

    public function getChannel(string $channelId): ?array
    {
        $result = $this->post('projects', [
            'id' => $channelId,
        ]);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = KavimoChannelCollectionDTO::make($result->json());

        return $jsonData->getMakeData();
    }

    public function createChannel(string $name, ?string $description = null, ?array $payload = null): ?array
    {
        $data         = [];
        $data['name'] = $name;
        if (null !== $description) {
            $data['description'] = $description;
        }
        $result = $this->post('projects/create', $data);
        if (!$this->succeed($result)) {
            return null;
        }

        return [
            'data' => [
                'id'           => $result->json()['response']['inserted_id'],
                'title'        => $name,
                'videos_count' => null,
            ],
            'payload' => $result->json()['response'],
        ];
    }

    public function updateChannel(string $channelId, string $name, ?string $description = null, ?array $payload = null): ?array
    {
        $array = [
            'id'   => $channelId,
            'name' => $name,
        ];
        if (null !== $description) {
            $array['description'] = $description;
        }

        $result = $this->post('projects/update', $array);
        if (!$this->succeed($result)) {
            return null;
        }

        return [
            'data' => [
                'id'           => $result->json()['response']['updated_id'],
                'title'        => $name,
                'videos_count' => null,
            ],
            'payload' => $result->json()['response'],
        ];
    }

    public function deleteChannel(string $channelId): bool
    {
        $result = $this->post('projects/delete', [
            'id' => $channelId,
        ]);
        if (!$this->succeed($result)) {
            return false;
        }

        return true;
    }

    public function getVideos(string $channelId, ?int $page = null, ?int $perPage = null): ?array
    {
        $data = [
            'project_id' => $channelId,
        ];

        $result = $this->post('medias', $data);

        if (!$this->succeed($result) || !\is_array($result->json()['response'])) {
            return [];
        }

        $jsonData = KavimoVideoCollectionDTO::collection($result->json());

        return $jsonData->getCollectionData();
    }

    public function getVideo(string $videoId): ?array
    {
        $result = $this->post('medias', [
            'media_id' => $videoId,
        ]);
        if (!$this->succeed($result)) {
            return null;
        }
        $jsonData = KavimoVideoCollectionDTO::make($result->json());

        return $jsonData->getMakeData();
    }

    public function createVideo(string $channelId, string $title, string $url, ?array $payload = null): ?CreateVideoDto
    {
        $result = $this->post('remote/create', [
            'url'        => $url,
            'project_id' => $channelId,
            'title'      => $title,
        ]);
        $createVideoDto = new CreateVideoDto();
        if (!$this->succeed($result)) {
            $createVideoDto->setStatusCode($result->status());
            return $createVideoDto;
        }

        $data           = $result['response'] ?? [];
        if(!isset($data['media_id']) || null === $data['media_id']){
            $createVideoDto->setStatusCode(SymfonyResponse::HTTP_BAD_REQUEST);
            $createVideoDto->setError('ویدیو در سرویس استریم ساخته نشد');
            return $createVideoDto;
        }
        $createVideoDto->setStatusCode(SymfonyResponse::HTTP_CREATED);
        $createVideoDto->setVideoId(($data['media_id'] ?? null));
        $createVideoDto->setTitle(($data['title'] ?? null));

        return $createVideoDto;
    }

    public function updateVideo(string $videoId, $title, ?string $description = null): ?array
    {
        $data = [
            'media_id' => $videoId,
            'title'    => $title,
        ];
        if (null !== $description) {
            $data['description'] = $description;
        }
        $result = $this->post('medias/update', $data);
        if (!$this->succeed($result)) {
            return null;
        }

        return $result->json();
    }

    public function deleteVideo(string $videoId): bool
    {
        $result = $this->post('medias/delete', [
            'media_id' => $videoId,
        ]);
        if (!$this->succeed($result)) {
            return false;
        }

        return true;
    }

    public function getVideoPlayerScript(string $videoId): ?string
    {
        $result = $this->post('medias', [
            'media_id' => $videoId,
        ]);
        if (!$this->succeed($result)) {
            return null;
        }
        $result = $result->json();
        $video  = $result['response'][0];
        if (!isset($video['progress']['ready_to_play']) || !$video['progress']['ready_to_play']) {
            return null;
        }

        return $video['embed_script'];
    }
}

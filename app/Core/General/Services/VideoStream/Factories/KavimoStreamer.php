<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\DTOs\KavimoChannelCollectionDTO;
use App\Core\General\Services\VideoStream\DTOs\KavimoVideoCollectionDTO;
use Illuminate\Support\Facades\Http;

class KavimoStreamer implements VideoStreamProviderInterface
{

    public function apiKey(): string
    {
        return config('services.video_streaming.api_key');
    }

    public function request(string $httpVerb, string $uri, array $data = [])
    {
        $uri = trim($uri, '/');
        $http = Http::retry(3, 100)->withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => $this->apiKey()
        ]);
        $url = "https://stream.7learn.com/api/v1/$uri/?access-token=" . $this->apiKey();
        if (count($data) === 0 || is_null($data)) {
            return $http->$httpVerb($url);
        }
        return $http->$httpVerb($url, $data);
    }

    public function get(string $uri, array $data = [])
    {
        return $this->request('GET', $uri, $data);
    }

    public function post(string $uri, array $data = [])
    {
        return $this->request('POST', $uri, $data);
    }

    public function patch(string $uri, array $data = [])
    {
        return $this->request('PATCH', $uri, $data);
    }

    public function delete(string $uri, array $data = [])
    {
        return $this->request('DELETE', $uri, $data);
    }

    public function succeed($result): bool
    {
        return $result->successful();
    }

    public function getChannels(int $page = null, $perPage = null)
    {
        $result = $this->post('projects');
        if (!$this->succeed($result))
            return null;

        $jsonData = KavimoChannelCollectionDTO::collection($result->json());
        return $jsonData->getCollectionData();
    }

    public function getChannel(string $channelId)
    {
        $result = $this->post('projects', ['id' => $channelId]);
        if (!$this->succeed($result))
            return null;

        $jsonData = KavimoChannelCollectionDTO::make($result->json());
        return $jsonData->getMakeData();
    }

    public function createChannel(string $name, string $description = null, array $payload = null)
    {
        $data['name'] = $name;
        if (!is_null($description)) {
            $data['description'] = $description;
        }
        $result = $this->post('projects/create', $data);
        if (!$this->succeed($result))
            return null;

        return [
            'data' => [
                'id' => $result->json()['response']['inserted_id'],
                'title' => $name,
                'videos_count' => null,
            ],
            'payload' => $result->json()['response']
        ];
    }

    public function updateChannel(string $channelId, string $name, string $description = null, array $payload = null)
    {
        $array = ['id' => $channelId, 'name' => $name];
        if (!is_null($description))
            $array['description'] = $description;

        $result = $this->post('projects/update', $array);
        if (!$this->succeed($result))
            return null;
        return [
            'data' => [
                'id' => $result->json()['response']['updated_id'],
                'title' => $name,
                'videos_count' => null,
            ],
            'payload' => $result->json()['response']
        ];
    }

    public function deleteChannel(string $channelId): bool
    {
        $result = $this->post('projects/delete', ['id' => $channelId]);
        if (!$this->succeed($result))
            return false;
        return true;
    }

    public function getVideos(string $channelId, int $page = null, $perPage = null)
    {
        $data = ["project_id" => $channelId];

        $result = $this->post('medias', $data);

        if (!$this->succeed($result) || !is_array($result->json()['response']))
            return [];

        $jsonData = KavimoVideoCollectionDTO::collection($result->json());
        return $jsonData->getCollectionData();
    }

    public function getVideo(string $videoId)
    {
        $result = $this->post('medias', ['media_id' => $videoId]);
        if (!$this->succeed($result))
            return null;
        $jsonData = KavimoVideoCollectionDTO::make($result->json());
        return $jsonData->getMakeData();
    }

    public function createVideo(string $channelId, string $title, string $url, $payload = null)
    {
        $result = $this->post('remote/create', ["url" => $url, 'project_id' => $channelId, 'title' => $title]);
        if (!$this->succeed($result))
            return null;
        return $result->json();
    }

    public function updateVideo(string $videoId, $title, $description = null)
    {
        $data = ['media_id' => $videoId, 'title' => $title];
        if (!is_null($description))
            $data['description'] = $description;
        $result = $this->post('medias/update', $data);
        if (!$this->succeed($result))
            return null;
        return $result->json();
    }

    public function deleteVideo(string $videoId): bool
    {
        $result = $this->post('medias/delete', ['media_id' => $videoId]);
        if (!$this->succeed($result))
            return false;
        return true;
    }

    public function getVideoPlayerScript(string $videoId)
    {
        $result = $this->post('medias', ['media_id' => $videoId]);
        if (!$this->succeed($result))
            return null;
        $result = $result->json();
        $video = $result['response'][0];
        if (!isset($video['progress']['ready_to_play']) || !$video['progress']['ready_to_play']) {
            return false;
        } else {
            return $video['embed_script'];
        }
    }
}

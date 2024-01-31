<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;
use App\Core\General\Services\VideoStream\DTOs\ArvanCloudChannelCollectionDTO;
use App\Core\General\Services\VideoStream\DTOs\ArvanCloudVideoCollectionDTO;
use Illuminate\Support\Facades\Http;

class ArvanCloudStreamer implements VideoStreamProviderInterface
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
        $url = "https://napi.arvancloud.ir/vod/2.0/$uri";
        if (count($data) === 0 || is_null($data)) {
            return $http->$httpVerb($url);
        }
        return $http->$httpVerb($url, $data);
    }

    public function get(string $uri, array $data = [])
    {
        return $this->request('get', $uri, $data);
    }

    public function post(string $uri, array $data = [])
    {
        return $this->request('post', $uri, $data);
    }

    public function patch(string $uri, array $data = [])
    {
        return $this->request('patch', $uri, $data);
    }

    public function delete(string $uri, array $data = [])
    {
        return $this->request('delete', $uri, $data);
    }

    public function succeed($result): bool
    {
        return $result->successful();
    }

    public function getChannels(int $page = null, $perPage = null)
    {
        $queryString = "?";
        $data = [];
        if (!is_null($page)) {
            $data['page'] = $page;
        }
        if (!is_null($perPage)) {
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

    public function getChannel(string $channelId)
    {
        $result = $this->get('channels/' . $channelId);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudChannelCollectionDTO::make($result->json());
        return $jsonData->getMakeData();
    }

    public function createChannel(string $name, string $description = null, array $payload = null)
    {
        $data['title'] = $name;
        if (!is_null($description)) {
            $data['description'] = $description;
        }
        if (!is_null($payload)) {
            $data = array_merge($data, $payload);
        }

        $result = $this->post('channels', $data);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudChannelCollectionDTO::make($result->json());
        return $jsonData->getMakeData();
    }

    public function updateChannel(string $channelId, string $name, string $description = null, array $payload = null)
    {
        $data['title'] = $name;
        if (!is_null($description)) {
            $data['description'] = $description;
        }
        if (!is_null($payload)) {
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

    public function getVideos(string $channelId, int $page = null, $perPage = null)
    {
        $queryString = "?";
        $data = [];
        if (!is_null($page)) {
            $data['page'] = $page;
        }
        if (!is_null($perPage)) {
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

    public function getVideo(string $videoId)
    {
        $result = $this->get('videos/' . $videoId);
        if (!$this->succeed($result)) {
            return null;
        }

        $jsonData = ArvanCloudVideoCollectionDTO::make($result->json());
        return $jsonData->getMakeData();
    }

    public function createVideo(string $channelId, string $title, string $url, $payload = null)
    {
        $data['title'] = $title;
        $data['video_url'] = $url;
        $data['convert_mode'] = config('services.video_streaming_arvan.convert_mode');
        if (!is_null($payload)) {
            $data = array_merge($data, $payload);
        }

        $result = $this->post('channels/' . $channelId . '/videos', $data);
        if (!$this->succeed($result)) {
            return null;
        }
        $jsonData = ArvanCloudVideoCollectionDTO::make($result->json());
        return $jsonData->getMakeData();
    }

    public function updateVideo(string $videoId, $title, $description = null)
    {
        $data['title'] = $title;
        if (!is_null($description)) {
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

    public function getVideoPlayerScript(string $videoId)
    {
        $result = $this->getVideo($videoId);
        if (!isset($result['data']['player_url'])) {
            return false;
        }
        $config = explode('config=', $result['data']['player_url'])[1];

        return '<div id="r1p_container" style="width:100% !important;">
    <div id="r1p" class="arvanplayer vjs-16-9" config="' . $config . '"></div></div>';
    }
}

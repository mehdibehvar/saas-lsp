<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;

class ArvanCloudStreamer implements VideoStreamProviderInterface
{

    public function apiKey(): string
    {
        return config('services.video_streaming.api_key');
    }

    public function request(string $httpVerb, string $uri, array $params = [])
    {
        $uri = trim($uri, '/');
        $endpoint = "https://napi.arvancloud.ir/vod/2.0/$uri";
        $crl = curl_init();

        curl_setopt($crl, CURLOPT_URL, $endpoint);
        curl_setopt($crl, CURLOPT_TIMEOUT, 3);
        curl_setopt($crl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($crl, CURLOPT_CUSTOMREQUEST, $httpVerb);
        curl_setopt($crl, CURLOPT_HTTPHEADER, ['Content-Type:application/json', 'Authorization:' . $this->apiKey()]);
        curl_setopt($crl, CURLOPT_POSTFIELDS, json_encode($params, JSON_UNESCAPED_UNICODE));


        $result = curl_exec($crl);
        $error = curl_error($crl);
        curl_close($crl);
        if ($error)
            return ['response' => "Error: $error"];

        return json_decode($result);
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
        return (!is_null($result) && $result->success);
    }

    public function getChannels()
    {
        $result = $this->post('channels');
        if (!$this->succeed($result))
            return null;
        return $result->response;
    }

    public function getChannel(string $channelId)
    {
        $result = $this->post('channels/' . $channelId);
        if (!$this->succeed($result))
            return null;
        return $result->response[0];
    }

    public function createChannel(array $data)
    {
        $params = [
            'title' => $data['name'],
            'description' => $data['description'] ?? null,
            'secure_link_enabled' => $data['secure_link_enabled'] ?? null,
            'secure_link_key' => $data['secure_link_key'] ?? null,
            'secure_link_with_ip' => $data['secure_link_with_ip'] ?? null,
            'ads_enabled' => $data['ads_enabled'] ?? null,
            'present_type' => $data['present_type'] ?? null,
            'campaign_id' => $data['campaign_id'] ?? null
        ];

        $result = $this->post('channels', $params);
        if (!$this->succeed($result))
            return null;
        return $result->response->inserted_id;
    }

    public function updateChannel(string $channelId, array $data)
    {
        $result = $this->patch('channels/' . $channelId, $data);
        if (!$this->succeed($result))
            return null;
        return $result->response->updated_id;
    }

    public function deleteChannel(string $channelId): bool
    {
        $result = $this->delete('channels/' . $channelId);
        if (!$this->succeed($result))
            return false;
        return true;
    }

    public function getVideos(string $channelId)
    {
        $result = $this->get('channels/' . $channelId . '/videos');
        if (!$this->succeed($result))
            return [];
        return $result->response;
    }

    public function getVideo(string $videoId)
    {
        $result = $this->get('videos/' . $videoId);
        if (!$this->succeed($result))
            return null;
        return $result->response[0];
    }

    public function updateVideo(string $videoId, $title, $description = null)
    {
        // TODO: Implement updateVideo() method.
    }

    public function deleteVideo(string $videoId): bool
    {
        $result = $this->delete('videos/' . $videoId);
        if (!$this->succeed($result))
            return false;
        return true;
    }
}

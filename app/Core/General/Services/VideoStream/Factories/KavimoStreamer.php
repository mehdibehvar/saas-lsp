<?php

namespace App\Core\General\Services\VideoStream\Factories;

use App\Core\General\Services\VideoStream\Contracts\VideoStreamProviderInterface;

class KavimoStreamer implements VideoStreamProviderInterface
{

    public function apiKey(): string
    {
        return config('services.video_streaming.api_key');
    }

    public function request(string $httpVerb, string $uri, array $data = [])
    {
        $uri = trim($uri, '/');
        $endpoint = "https://stream.7learn.com/api/v1/$uri/?access-token=" . $this->apiKey();
        $crl = curl_init();

        curl_setopt($crl, CURLOPT_URL, $endpoint);
        curl_setopt($crl, CURLOPT_TIMEOUT, 3);
        curl_setopt($crl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($crl, CURLOPT_CUSTOMREQUEST, $httpVerb);

        if (isset($data['source'])) {
            $filePath = $data['source'];
            $data['source'] = curl_file_create($filePath, mime_content_type($filePath), basename($filePath));
            curl_setopt($crl, CURLOPT_POSTFIELDS, $data);
        } else {
            curl_setopt($crl, CURLOPT_HTTPHEADER, ['Content-Type:application/json']);
            curl_setopt($crl, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
        }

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

    public function getChannels(int $page = null, $perPage = null)
    {
        $result = $this->post('projects');
        if (!$this->succeed($result))
            return null;
        return $result->response;
    }

    public function getChannel(string $channelId)
    {
        $result = $this->post('projects', ['id' => $channelId]);
        if (!$this->succeed($result))
            return null;
        return $result->response[0];
    }

    public function createChannel(string $name, string $description = null, array $payload = null)
    {
        $data['name'] = $name;
        if (!is_null($description)){
            $data['description'] = $description;
        }
        $result = $this->post('projects/create', $data);
        if (!$this->succeed($result))
            return null;
        return $result->response->inserted_id;
    }

    public function updateChannel(string $channelId, array $data)
    {
        $array = ['id' => $channelId, 'name' => $data['name']];
        if (isset($data['description']) && !is_null($data['description']))
            $array['description'] = $data['description'];

        $result = $this->post('projects/update', $array);
        if (!$this->succeed($result))
            return null;
        return $result->response->updated_id;
    }

    public function deleteChannel(string $channelId): bool
    {
        $result = $this->post('projects/delete', ['id' => $channelId]);
        if (!$this->succeed($result))
            return false;
        return true;
    }

    public function getVideos(string $channelId)
    {
        $data = ["project_id" => $channelId];

        $result = $this->post('medias', $data);

        if (!$this->succeed($result))
            return [];

        return $result->response;
    }

    public function getVideo(string $videoId)
    {
        $result = $this->post('medias', ['media_id' => $videoId]);
        if (!$this->succeed($result))
            return null;
        return $result->response[0];
    }

    public function updateVideo(string $videoId, $title, $description = null)
    {
        $data = ['media_id' => $videoId, 'title' => $title];
        if (!is_null($description))
            $data['description'] = $description;
        $result = $this->post('medias/update', $data);
        if (!$this->succeed($result))
            return null;
        return $result->response->media_id;
    }

    public function deleteVideo(string $videoId): bool
    {
        $result = $this->post('medias/delete', ['media_id' => $videoId]);
        if (!$this->succeed($result))
            return false;
        return true;
    }

    public function createVideo(string $channelId, string $title, $convertMode = null, $payload = null)
    {
        // TODO: Implement createVideo() method.
    }
}

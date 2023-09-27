<?php

namespace App\Core\General\Services\VideoStream\DTOs;

use App\Core\User\Entities\User;

class KavimoVideoCollectionDTO
{
    private array $data;
    private array $payload;
    private array $video;

    public static function collection(array $data): self
    {
        $createArvanCloudStreamerDTO = new self();

        $createArvanCloudStreamerDTO->data = $data['response'];
        $createArvanCloudStreamerDTO->payload = $data['response'];
        return $createArvanCloudStreamerDTO;
    }

    public static function make(array $data)
    {
        $createArvanCloudStreamerDTO = new self();

        $createArvanCloudStreamerDTO->video = $data['response'][0];
        $createArvanCloudStreamerDTO->payload = $data['response'][0];
        return $createArvanCloudStreamerDTO;
    }

    public function getCollectionData(): array
    {
        return [
            'data' => $this->getData(),
            'links' => [],
            'meta' => [],
            'payload' => $this->getPayload(),
        ];
    }

    public function getMakeData(): array
    {
        return [
            'data' => $this->getChannel(),
            'payload' => $this->getPayload(),
        ];
    }

    public function getPayload(): array
    {
        return $this->payload;
    }

    public function getData(): array
    {
        return collect($this->data)->map(function ($data) {
            return [
                'id' => $data['media_id'],
                'title' => $data['title'],
                'channel_id' => $data['project_id'],
                'channel_title' => null,
                'download_url' => $data['embed_url'],
                'player_url' => $data['embed_script'],
                'duration'=> $data['duration'] ?? null,
            ];
        })->toArray();
    }

    public function getChannel()
    {
        return [
            'id' => $this->video['media_id'],
            'title' => $this->video['title'],
            'channel_id' => $this->video['project_id'],
            'channel_title' => null,
            'download_url' => $this->video['embed_url'],
            'player_url' => $this->video['embed_script'],
            'duration'=> $this->video['duration'],
        ];
    }


}

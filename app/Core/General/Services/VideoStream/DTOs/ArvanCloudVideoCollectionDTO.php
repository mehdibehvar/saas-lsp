<?php

namespace App\Core\General\Services\VideoStream\DTOs;

use App\Core\User\Entities\User;

class ArvanCloudVideoCollectionDTO
{
    private array $links;
    private array $meta;
    private array $data;
    private array $payload;
    private array $video;


    public static function collection(array $data): self
    {
        $createArvanCloudStreamerDTO = new self();

        $createArvanCloudStreamerDTO->data = $data['data'];
        $createArvanCloudStreamerDTO->links = $data['links'];
        $createArvanCloudStreamerDTO->meta = $data['meta'];
        $createArvanCloudStreamerDTO->payload = $data['data'];
        return $createArvanCloudStreamerDTO;
    }

    public static function make(array $data)
    {
        $createArvanCloudStreamerDTO = new self();

        $createArvanCloudStreamerDTO->video = $data['data'];
        $createArvanCloudStreamerDTO->payload = $data['data'];
        return $createArvanCloudStreamerDTO;
    }

    public function getCollectionData(): array
    {
        return [
            'data' => $this->getData(),
            'links' => $this->getLinks(),
            'meta' => $this->getMeta(),
            'payload' => $this->getPayload(),
        ];
    }

    public function getMakeData(): array
    {
        return [
            'data' => $this->getVideo(),
            'payload' => $this->getPayload(),
        ];
    }

    /**
     * @return array
     */
    public function getLinks(): array
    {
        return $this->links;
    }

    /**
     * @return array
     */
    public function getMeta(): array
    {
        return $this->meta;
    }

    public function getPayload(): array
    {
        return $this->payload;
    }

    public function getData(): array
    {
        return collect($this->data)->map(function ($data) {
            return [
                'id' => $data['id'],
                'title' => $data['title'],
                'channel_id' => $data['channel']['id'],
                'channel_title' => $data['channel']['title'],
                'download_url' => $data['video_url'],
                'player_url' => $data['player_url'],
                'duration' => $data['file_info']['general']['duration'] ?? null,
            ];
        })->toArray();
    }

    public function getVideo()
    {
        return [
            'id' => $this->video['id'],
            'title' => $this->video['title'],
            'channel_id' => $this->video['channel']['id'],
            'channel_title' => $this->video['channel']['title'],
            'download_url' => $this->video['video_url'],
            'player_url' => $this->video['player_url'],
            'duration' => $this->video['file_info']['general']['duration'] ?? null,
        ];
    }


}

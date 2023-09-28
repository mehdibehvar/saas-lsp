<?php

namespace App\Core\General\Services\VideoStream\DTOs;

use App\Core\User\Entities\User;

class ArvanCloudChannelCollectionDTO
{
    private array $links;
    private array $meta;
    private array $data;
    private array $payload;
    private array $channel;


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

        $createArvanCloudStreamerDTO->channel = $data['data'];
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
            'data' => $this->getChannel(),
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
                'videos_count' => $data['videos_count'],
            ];
        })->toArray();
    }

    public function getChannel()
    {
        return [
            'id' => $this->channel['id'],
            'title' => $this->channel['title'],
            'videos_count' => $this->channel['videos_count']
        ];
    }


}

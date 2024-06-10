<?php

namespace App\Core\BPMS\Entities\ValueObjects;

use Illuminate\Contracts\Support\Arrayable;

class TaskPayloadObject implements Arrayable
{
    private array $additionalData = [];

    public function __construct(
        public readonly string $source,
        public readonly ?string $timeToCall = null,
    ) {
    }

    public function addItem(string $key, mixed $value): self
    {
        $this->additionalData[$key] = $value;

        return $this;
    }

    public function get(string $key): mixed
    {
        return $this->additionalData[$key] ?? null;
    }

    public function setOtherData(array $data): self
    {
        if (isset($data['source'])) {
            unset($data['source']);
        }
        if (isset($data['timeToCall'])) {
            unset($data['timeToCall']);
        }
        if (empty($data)) {
            return $this;
        }

        foreach ($data as $key => $value) {
            $this->addItem($key, $value);
        }

        return $this;
    }

    public function toArray()
    {
        return array_merge(
            [
                'source' => $this->source,
                'timeToCall' => $this->timeToCall,
            ],
            $this->additionalData
        );
    }
}

<?php

namespace App\Core\BPMS\Entities\ValueObjects;

use Illuminate\Contracts\Support\Arrayable;

class FollowupPayloadObject implements Arrayable
{
    private array $additionalData = [];

    public array $changes = [];

    public array $variables = [];

    public array $duplicatedRequestData = [];

    public function setOtherData(array $data): self
    {
        if (isset($data['duplicated_request_data'])) {
            unset($data['duplicated_request_data']);
        }

        if (isset($data['duplicatedRequestData'])) {
            unset($data['duplicatedRequestData']);
        }

        if (isset($data['changes'])) {
            unset($data['changes']);
        }

        if (isset($data['variables'])) {
            unset($data['variables']);
        }

        if (empty($data)) {
            return $this;
        }

        foreach ($data as $key => $value) {
            $this->addItem($key, $value);
        }

        return $this;
    }

    public function addItem(string $key, mixed $value): self
    {
        $this->additionalData[$key] = $value;

        return $this;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->additionalData[$key] ?? $default;
    }

    public function toArray()
    {
        return array_merge(
            [
                'changes' => $this->changes,
                'variables' => $this->variables,
                'duplicatedRequestData' => $this->duplicatedRequestData,
            ],
            $this->additionalData
        );
    }
}

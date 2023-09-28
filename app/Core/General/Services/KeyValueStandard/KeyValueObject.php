<?php

namespace App\Core\General\Services\KeyValueStandard;

class KeyValueObject
{
    public function __construct(public string|array $data)
    {
        $this->data = $this->toArray();
    }

    public function toArray()
    {
        if (is_array($this->data)) {
            return $this->data;
        }

        $data = json_decode($this->data);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $data;
        }

        return $this->deserialize();
    }

    public function deserialize()
    {
        return KeyValueHelper::deserialize($this->data);
    }

    public function serialize()
    {
        return KeyValueHelper::serialize($this->data);
    }
}

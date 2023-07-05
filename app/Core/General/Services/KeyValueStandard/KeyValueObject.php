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
        $data = [];
        foreach (preg_split('/\n|\r/', $this->data, -1, PREG_SPLIT_NO_EMPTY) as $item) {
            if (empty($item)) {
                continue;
            }
            [$key,] = explode(':', $item);
            $value = str_replace("$key:", '', $item);
            $data[$key] = $value;
        }

        return $data;
    }

    public function serialize()
    {
        if (is_string($this->data)) {
            return $this->data;
        }

        $str = '';
        foreach ($this->data as $key => $value) {
            $str .= "$key:$value\n";
        }

        return $str;
    }
}

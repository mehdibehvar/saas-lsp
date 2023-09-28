<?php

namespace App\Core\General\Services\KeyValueStandard;

use Illuminate\Support\Arr;

class KeyValueHelper
{
    public static function deserialize($str)
    {
        $data = [];
        foreach (preg_split('/\n|\r/', $str, -1, PREG_SPLIT_NO_EMPTY) as $item) {
            if (empty($item)) {
                continue;
            }
            [$key,] = explode(':', $item);
            $value = str_replace("$key:", '', $item);
            $data[$key] = $value;
        }

        return $data;
    }

    public static function serialize($data)
    {
        if (is_string($data)) {
            return $data;
        }

        $str = '';
        if (Arr::isAssoc($data)) {
            foreach ($data as $key => $value) {
                $str .= "$key:$value\n";
            }

            return $str;
        }

        foreach ($data as $value) {
            $str .= "$value\n";
        }

        return $str;
    }
}

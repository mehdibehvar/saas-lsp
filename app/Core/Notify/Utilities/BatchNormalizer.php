<?php

namespace App\Core\Notify\Utilities;

class BatchNormalizer
{
    public static function normalize(array $batches): array
    {
        $data = [];
        foreach ($batches as $batch) {
            if (!str_contains($batch, ',')) {
                $data[$batch][] = 0;

                continue;
            }
            list($table, $valueId) = explode(',', $batch);
            $data[$table][]        = $valueId;
        }

        return $data;
    }
}

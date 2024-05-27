<?php

namespace App\Core\BPMS\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;

/**
 * @property array $resource
 */
class DuplicatedRequestDataTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        if (
            empty($this->resource->duplicated_request_data)
            || ! \is_array($this->resource->duplicated_request_data)
        ) {
            return [];
        }

        $persianTaskMap = trans('bpms::task-attributes');
        $duplicatedTaskData = [];

        foreach ($this->resource->duplicated_request_data as $key => $value) {
            $persianKey = $persianTaskMap[$key] ?? $key;
            $duplicatedTaskData[] = [
                'key' => $persianKey,
                'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value,
            ];
        }

        return $duplicatedTaskData;
    }
}

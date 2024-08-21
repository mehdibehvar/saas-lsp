<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\BPMS\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;

/**
 * @property array $resource
 */
class DuplicatedRequestDataTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        if (empty($this->resource->duplicatedRequestData)
            || !\is_array($this->resource->duplicatedRequestData)
        ) {
            return [];
        }

        $persianTaskMap     = trans('bpms::task-attributes');
        $duplicatedTaskData = [];

        foreach ($this->resource->duplicatedRequestData as $key => $value) {
            if (in_array($key, ['variable_values', 'payload'])) {
                continue;
            }
            $persianKey           = $persianTaskMap[$key] ?? $key;
            $duplicatedTaskData[] = [
                'key'   => $persianKey,
                'value' => \is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value,
            ];
        }

        return $duplicatedTaskData;
    }
}

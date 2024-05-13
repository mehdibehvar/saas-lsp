<?php

namespace App\Core\Notify\Http\Transformers;

use App\Core\General\Services\CustomSelect\DefaultOptions;
use App\Core\Notify\Utilities\BatchNormalizer;
use App\Core\User\Entities\User;
use App\Http\Resources\BaseResourceTransformer;

/**
 * @property-read object $resource
 */
class MassJsonTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'batches' => !empty($this->resource->batches)
                ? (new DefaultOptions(BatchNormalizer::normalize($this->resource->batches)))->getOptions()
                : [],
            'users' => !empty($this->resource->user_ids)
                ? User::query()
                    ->whereIn('id', $this->resource->user_ids)
                    ->get(['id', 'display_name', 'real_name'])
                    ->pluck('full_name', 'id')
                    ->toArray()
                : [],
        ];
    }
}

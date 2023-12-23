<?php

namespace App\Transformers;

use League\Fractal\Resource\Collection;

class ImageTransformer extends BaseTransformer
{
    public function transform($model): array|Collection|null
    {
        return is_string($model) ? $this->fromPath($model) : $this->fromModel($model);
    }

    private function fromPath($model)
    {
        $info = getimagesize($model);
        return [
            'main' => [
                'id' => null,
                'path' => preg_replace('#^.+://[^/]+#', '', $model),
                'url' => $model,
                'width' => $info[0] ?? 0,
                'height' => $info[1] ?? 0,
            ],
            'medium' => null,
            'small' => null,
        ];
    }

    private function fromModel($model)
    {
        $info = getimagesize($model->url);
        return [
            'main' => [
                'id' => $model->id,
                'path' => preg_replace('#^.+://[^/]+#', '', $model->url),
                'url' => $model->url,
                'width' => $info[0] ?? 0,
                'height' => $info[1] ?? 0,
            ],
            'medium' => null,
            'small' => null,
        ];
    }
}

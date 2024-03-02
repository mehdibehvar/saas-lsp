<?php

namespace App\Transformers;

use League\Fractal\Resource\Collection;

class ImageTransformer extends BaseTransformer
{
    protected $data = [
        'main'   => null,
        'medium' => null,
        'small'  => null,
    ];

    public function transform($model): array | Collection | null
    {
        return is_string($model) ? $this->fromPath($model) : $this->fromModel($model);
    }

    private function fromPath($model)
    {
        $url = storage_url($model);
        $info = @getimagesize($url);
        $this->setMain(
            [
                'id'     => null,
                'path'   => preg_replace('#^.+://[^/]+#', '', $model),
                'url'    => storage_url($model),
                'width'  => $info[0] ?? 0,
                'height' => $info[1] ?? 0,
            ]
        );

        return $this->data;
    }

    private function fromModel($model)
    {
        $url = storage_url($model->url);
        $info = @getimagesize($url);

        $this->setMain(
            [
                'id'     => $model->id,
                'path'   => preg_replace('#^.+://[^/]+#', '', $model->url),
                'url'    => storage_url($model->url),
                'width'  => $info[0] ?? 0,
                'height' => $info[1] ?? 0,
            ]
        );

        return $this->data;
    }

    protected function setMain(array $data): self
    {
        $this->data['main'] = $data;
        if (!isset($this->data['medium']) || is_null($this->data['medium'])) {
            $this->data['medium'] = $data;
        }

        if (!isset($this->data['small']) || is_null($this->data['small'])) {
            $this->data['small'] = $data;
        }

        return $this;
    }
}

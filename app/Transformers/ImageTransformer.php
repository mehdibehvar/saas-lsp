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
        if (is_string($model)) {
            $url = $model;
        } else {
            $url = $model->url;
        }

        $parsedUrl = parse_url($url);

        if (! isset($parsedUrl['scheme']) && ! isset($parsedUrl['host'])) {
            $url = storage_url($url);
        }

        return $this->transformUrl($url);
    }

    private function transformUrl($url)
    {
        $info = @getimagesize($url);
        $this->setMain(
            [
                'id'     => null,
                'path'   => preg_replace('#^.+://[^/]+#', '', $url),
                'url'    => $url,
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

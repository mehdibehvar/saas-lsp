<?php

namespace App\Transformers;

use League\Fractal\Resource\Collection;

class ImageTransformer extends BaseTransformer
{
    protected $data = [
        'main' => null,
        'medium' => null,
        'small' => null,
    ];

    public function transform($model): array|Collection|null
    {
        if (is_string($model)) {
            $url = $model;
        } elseif (is_array($model)) {
            $url = $model['url'] ?? null;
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
        $this->set($url, 'small');
        $this->set($url, 'medium', 300);
        $this->set($url, 'main', 580);

        return $this->data;
    }

    protected function set($url, $size, $dimension = 80): self
    {
        if (str_contains($url, 's=80')) {
            $url = str_replace('s=80', "s=$dimension", $url);
            $width = $height = $dimension;
        } else {
            // TODO get size of image refactor
//            $info = @getimagesize($url);
            $width = $info[0] ?? 0;
            $height = $info[1] ?? 0;
        }

        $this->data[$size] = [
            'id' => null,
            'path' => preg_replace('#^.+://[^/]+#', '', $url),
            'url' => $url,
            'width' => $width,
            'height' => $height,
        ];

        return $this;
    }
}

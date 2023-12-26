<?php

namespace App\Transformers;

use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Http\Request;
use League\Fractal\Resource\Collection;

class KeyValTransformer extends BaseTransformer
{
    public function __construct(Request $request, private string $field)
    {
        $this->request = $request;
    }

    public function transform($model): array|Collection|null
    {
        if ($model instanceof Paginator) {
            $data = $model->getCollection();
            $data = $data->pluck($this->field, 'id');
            $model->setCollection($data);

            return $model->toArray();
        }
        return $model->pluck($this->field, 'id')->toArray();
    }
}

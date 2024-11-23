<?php

namespace App\Core\Quiz\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;

class AnswersheetListTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->quiz->productItem->title,
            'subtitle' => $this->quiz->productItem->product->title,
            'user' => $this->user,
            'status_in_persian' => $this->status->toPersian(),
            'status_class' => $this->status->toClass(),
            'duration' => $this->duration,
            'point' => $this->point ?? 0,
            'quiz_type_in_persian' => $this->quiz->type->toPersian()
        ];
    }
}

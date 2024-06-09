<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Scope;

class AuthTransformer extends BaseTransformer
{
    protected array $blackListFields = [
        'password',
    ];

    public function transform($model): null | array | Collection
    {
        $user = (new UserTransformer($this->request))->transformOne($model->user)->toArray();

        return [
            'user' => $user,
            'auth' => isset($model->token) ? $model->token : null,
            'redirect_path' => $model->redirectPath
        ];
    }
}

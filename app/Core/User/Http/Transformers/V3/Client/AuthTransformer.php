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

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;

class AuthTransformer extends BaseTransformer
{
    protected array $blackListFields = [
        'password',
    ];

    public function transform($model): null|array|Collection
    {
        $user = (new UserTransformer($this->request))->transformOne($model->user)->toArray();

        return [
            'user'          => $user,
            'auth'          => $model->token ?? null,
            'is_registered' => $model->isRegistered,
            'redirect_path' => $model->redirectPath,
        ];
    }
}

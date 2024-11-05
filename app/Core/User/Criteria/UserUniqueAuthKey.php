<?php

declare(strict_types=1);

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

namespace App\Core\User\Criteria;

use App\Core\User\Services\Auth\Types\UniqueKey;
use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

class UserUniqueAuthKey implements CriteriaInterface
{
    public function __construct(
        private UniqueKey $uniqueKey
    ) {
    }

    public function apply($model, RepositoryInterface $repository)
    {
        return $model->where(function ($q) {
            return $q->orWhere('mobile', $this->uniqueKey->value)
                ->orWhere('email', $this->uniqueKey->value)
                ->orWhere('username', $this->uniqueKey->value)
                ->orWhere('national_code', $this->uniqueKey->value);
        });
    }
}

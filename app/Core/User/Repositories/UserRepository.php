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

namespace App\Core\User\Repositories;

use App\Core\User\Entities\User;
use App\Repositories\BaseRepository;

class UserRepository extends BaseRepository
{

    protected $fieldSearchable = [
        'id' => '=',
        'mobile' => 'like',
        'email' => 'in',
        'slug' => 'like',
        'display_name' => '=',
        'real_name' => '=',
        'city' => '=',
    ];

    public function model(): string
    {
        return User::class;
    }

    public function findByMobile(string $mobile): ?User
    {
        return $this->queryWithAppliesAndWithoutFilters()
            ->where('mobile', '=', $mobile)
            ->first();
    }

    public function createFromMobile(string $mobile, ?string $fullName = null): User
    {
        return $this->create(
            [
                'mobile' => $mobile,
                'display_name' => $fullName,
                'real_name' => $fullName,
                'meta' => [
                    'mobile_verified' => true,
                ],
            ]
        );
    }
}

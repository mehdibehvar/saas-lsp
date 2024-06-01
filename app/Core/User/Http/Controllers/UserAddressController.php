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

namespace App\Core\User\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Location\Repositories\AddressRepository;
use App\Core\User\Entities\User;
use App\Core\User\Http\Requests\Web\UpdateUserAddressRequest;
use App\Core\User\Repositories\UserRepository;

class UserAddressController
{
    private const UPDATED_MESSAGE = 'بروزرسانی شد';

    public function __construct(
        private readonly AddressRepository $addressRepository,
        private readonly UserRepository $userRepository
    ) {
    }

    public function update(UpdateUserAddressRequest $request)
    {
        $user = $this->userRepository
            ->find($request->get('user_id'));
        $this->addressRepository
            ->updateOrCreate(
                [
                    'user_id' => $user->id,
                ],
                [
                    'receiver_mobile' => $user->mobile,
                    'receiver_name'   => $user->full_name,
                    'country_id'      => $request->get('country_id'),
                    'province_id'     => $request->get('province_id'),
                    'city_id'         => $request->get('city_id'),
                    'address'         => $request->get('address'),
                    'postal_code'     => $request->get('postal_code'),
                ]
            )
        ;

        return JsonResponse::success(self::UPDATED_MESSAGE);
    }
}

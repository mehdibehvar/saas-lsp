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

namespace App\Core\User\Http\Controllers\API\V3\Client;

use App\Core\User\Entities\PersonalAccessToken;
use App\Core\User\Http\Requests\API\V3\Admin\LogoutAccessTokenRequest;
use App\Core\User\Http\Transformers\V3\Client\AccessTokenTransformer;
use App\Core\User\Repositories\AccessTokenRepository;
use App\Http\Controllers\BaseAdminAPIController;

class AccessTokenController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(AccessTokenRepository::class), resolve(AccessTokenTransformer::class));
    }

    public function logout(LogoutAccessTokenRequest $request)
    {
        $token       = $request->get('token');
        $accessToken = $this->repository
            ->where('token', '=', $token)
            ->first()
        ;
        if (null === $accessToken) {
            $accessToken = PersonalAccessToken::findToken($token);
        }

        if (null === $accessToken) {
            return $this->response->failed('توکن مورد نظر یافت نشد!');
        }

        $accessToken->update([
            'logout_at' => now(),
        ]);

        return $this->response->success([], 'توکن مورد نظر خارج شد');
    }
}

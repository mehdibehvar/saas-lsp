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

namespace App\Services\AccessVerifier\Contracts;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use Illuminate\Http\Request;

abstract class BaseVerifier implements Verifier
{
    protected Verifier $nextVerifier;

    public function setNext(Verifier $verifier): self
    {
        $this->nextVerifier = $verifier;

        return $verifier;
    }

    protected function next(Request $request): AccessResponse
    {
        if (isset($this->nextVerifier)) {
            return $this->nextVerifier->verify($request);
        }

        return AccessResponse::allow();
    }

    protected function isRequestIn(Request $request, array $routeList, array $urlList = []): bool
    {
        return $request->routeIs($routeList) || \in_array($request->url(), $urlList, true);
    }
}

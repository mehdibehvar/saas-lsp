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

namespace App\Http\Middleware;

use App\Core\General\Utilities\StringUtility;
use Illuminate\Http\Request;

class NormalizeSearchKey
{
    public function handle(Request $request, \Closure $next)
    {
        if ($request->has('s')) {
            $normalSearchKey = StringUtility::normalizeSearchKey(
                $request->get('s')
            );
            $request->merge(['s' => $normalSearchKey]);
        }

        return $next($request);
    }
}

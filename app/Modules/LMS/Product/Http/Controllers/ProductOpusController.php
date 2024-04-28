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

namespace App\Modules\LMS\Product\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Product\Http\Filters\ProductOpusFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductOpusController extends Controller
{
    public function list(Request $request)
    {
        $opuses = (new ProductOpusFilter())
            ->select()
            ->search($request->get('s'))
            ->byProductId($request->get('pi'))
            ->with(['product', 'mediaFile'])
            ->latest()
            ->paginate()
        ;

        return WebResponse::view('modules.lms.opus.list', compact('opuses'));
    }
}

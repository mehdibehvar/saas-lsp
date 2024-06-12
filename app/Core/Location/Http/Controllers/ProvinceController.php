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

namespace App\Core\Location\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Location\Criterias\LocationSearchCriteria;
use App\Core\Location\Repositories\ProvinceRepository;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function __construct(
        private readonly ProvinceRepository $provinceRepository,
    ) {
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key       = $request->get('key', 'id');
        $value     = $request->get('value', 'name');

        $data = $this->provinceRepository
            ->pushCriteria(LocationSearchCriteria::class, [
                'searchKey' => $searchKey,
            ])
            ->paginate(
                $request->get('p', config('pagination.default_per_page')),
                ["{$key} as key", "{$value} as value"]
            )
        ;

        return JsonResponse::success('', compact('data'));
    }
}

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

namespace App\Core\Brand\Http\Controllers;

use App\Core\Brand\Enums\ContactInfoType;
use App\Core\Brand\Http\Filters\BrandFilter;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function __construct(
        private BrandRepository $brandRepository
    ) {}

    public function list(Request $request)
    {
        $brands = (new BrandFilter())
            ->search($request->get('s'))
            ->latest()
            ->paginate()
        ;

        return WebResponse::view(
            'modules.core.brand.list',
            get_defined_vars()
        );
    }

    public function add(Request $request)
    {
        $contactTypes = ContactInfoType::cases();

        return WebResponse::view('modules.core.brand.add', compact('contactTypes'));
    }

    public function edit(Request $request, int $brandId)
    {
        $brand        = $this->brandRepository->find($brandId);
        $contactTypes = ContactInfoType::cases();

        return WebResponse::view('modules.core.brand.edit', compact('brand', 'contactTypes'));
    }
}

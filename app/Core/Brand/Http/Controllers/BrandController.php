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

namespace App\Core\Brand\Http\Controllers;

use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Enums\BrandSupervisorType;
use App\Core\Brand\Enums\ContactInfoType;
use App\Core\Brand\Http\Filters\BrandFilter;
use App\Core\Brand\Repositories\BrandContactInfoRepository;
use App\Core\Brand\Repositories\BrandRepository;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function __construct(
        private BrandRepository $brandRepository,
        private BrandContactInfoRepository $contactInfoRepo
    ) {
    }

    public function list(Request $request)
    {
        $brands = (new BrandFilter())
            ->with(['contactInfos', 'city', 'media'])
            ->search($request->get('s'))
            ->latest()
            ->paginate();

        $brands->map(function ($brand) {
            $brand->logo = $brand->getFirstMediaUrl(MediaCollectionEnum::LOGO->value, MediaConversionEnum::SMALL_THUMBNAIL->value);
        });

        return WebResponse::view(
            'modules.core.brand.list',
            compact('brands'),
        );
    }

    public function addOrEdit(Request $request, Brand $brand)
    {
        $contactTypes          = ContactInfoType::cases();
        $brandSupervisorsTypes = BrandSupervisorType::casesWithName();

        $brand->logo = $brand->getFirstMediaUrl(MediaCollectionEnum::LOGO->value);
        $brands = (new BrandFilter())
            ->with(['contactInfos', 'city', 'media'])
            ->latest();
        if ($request->is('*/edit')) {
            $contactInfos = $this->contactInfoRepo->where('brand_id', $brand->id)->get();
            $brands = $brands->where('id', '!=', $brand->id)->get();
            $brands->map(function ($brand) {
                $brand->logo = $brand->getFirstMediaUrl(MediaCollectionEnum::LOGO->value, MediaConversionEnum::MEDIUM_THUMBNAIL->value);
            });
            return WebResponse::view(
                'modules.core.brand.edit',
                compact('brand', 'contactTypes', 'contactInfos', 'brands', 'brandSupervisorsTypes')
            );
        }
        $brands = $brands->get();
        $brands->map(function ($brand) {
            $brand->logo = $brand->getFirstMediaUrl(MediaCollectionEnum::LOGO->value, MediaConversionEnum::MEDIUM_THUMBNAIL->value);
        });
        return WebResponse::view('modules.core.brand.add', compact('contactTypes', 'brands', 'brandSupervisorsTypes'));
    }
}

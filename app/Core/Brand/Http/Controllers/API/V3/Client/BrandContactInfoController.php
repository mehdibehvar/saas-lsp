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

namespace App\Core\Brand\Http\Controllers\API\V3\Client;

use App\Core\Brand\Enums\ContactInfoType;
use App\Core\Brand\Http\Transformers\V3\Client\BrandContactInfoTransformer;
use App\Core\Brand\Repositories\BrandContactInfoRepository;
use App\Http\Controllers\BaseClientAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandContactInfoController extends BaseClientAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(BrandContactInfoRepository::class), resolve(BrandContactInfoTransformer::class));
    }

    public function types(Request $request)
    {
        return $this->response->success(ContactInfoType::casesWithName());
    }
}

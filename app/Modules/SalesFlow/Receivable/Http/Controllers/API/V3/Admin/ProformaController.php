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

namespace App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CartTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Receivable\Services\Proforma\PrepareProformaFormData;
use Illuminate\Http\Request;

class ProformaController extends BaseAdminAPIController
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartTransformer $cartTransformer
    ) {
        parent::__construct($this->cartRepository, $this->cartTransformer);
    }

    public function formData(Request $request)
    {
        $mobile = $request->route('mobile');
        if (empty($mobile) || !is_valid_mobile($mobile)) {
            return $this->response->failed(
                'مقادیر ارسال شده صحیح نمی باشد.'
            );
        }

        $response = resolve(PrepareProformaFormData::class)
            ->prepareData($mobile)
        ;

        return $this->response->success(
            $response->toArray()
        );
    }
}

<?php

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
        if (empty($mobile) || ! is_valid_mobile($mobile)) {
            return $this->response->failed(
                'مقادیر ارسال شده صحیح نمی باشد.'
            );
        }

        $response = resolve(PrepareProformaFormData::class)
            ->prepareData($mobile)
        ;

        if ($response->isEmpty()) {
            return $this->response->failed(
                'مقادیر ارسال شده صحیح نمی باشد.'
            );
        }

        return $this->response->success(
            $response->toArray()
        );
    }
}

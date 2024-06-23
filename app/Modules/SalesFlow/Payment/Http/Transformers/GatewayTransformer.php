<?php

namespace App\Modules\SalesFlow\Payment\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;

/** @property \App\Modules\SalesFlow\Payment\Entities\Gateway $resource */
class GatewayTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->resource->id,
            'name_en' => $this->resource->name_en,
            'name_fa' => $this->resource->name_fa,
            'driver' => $this->resource->driver,
            'is_active' => $this->resource->is_active,
            'is_default' => $this->resource->is_default,
            'textarea_auth_info' => $this->resource->auth_info->serialize(),
            'feePercentage' => GatewayConfigs::getFeePercentage($this->resource),
            'isInstallmentPaymentAvailable' => GatewayConfigs::isInstallmentPaymentAvailable($this->resource),
            'isDiscountAvailable' => GatewayConfigs::isDiscountAvailable($this->resource),
        ];
    }
}

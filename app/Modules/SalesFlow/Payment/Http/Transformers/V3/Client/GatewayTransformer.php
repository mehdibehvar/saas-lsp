<?php

namespace App\Modules\SalesFlow\Payment\Http\Transformers\V3\Client;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use App\Transformers\BaseTransformer;
use Illuminate\Support\Facades\Vite;
use League\Fractal\Resource\Collection;

class GatewayTransformer extends BaseTransformer
{
    protected array $availableIncludes = [
        'payments',
    ];

    /** You can un-comment fields that want never present: */
    protected array $hiddenFieldsInTransformMany = [
        'is_active',
        'deleted_at',
        'updated_at',
        'created_at',
    ];

    /** You can un-comment fields that want never present: */
    protected array $hiddenFieldsInTransformOne = [
        'is_active',
        'deleted_at',
        'updated_at',
        'created_at',
    ];

    /** You can un-comment fields that want never present: */
    protected array $blackListFields = [
        'driver',
        'auth_info',
    ];

    protected array $additionalFields = [
        'isInstallmentPaymentAvailable',
        'isDiscountAvailable',
        'thumbnail',
    ];

    public function includePayments(Gateway $gateway): Collection
    {
        $payments = $gateway->payments;

        return $this->collection(
            $payments,
            new PaymentTransformer($this->request),
            'payments'
        );
    }

    public function addIsInstallmentPaymentAvailable(Gateway $gateway): bool
    {
        return GatewayConfigs::isInstallmentPaymentAvailable($gateway);
    }

    public function addIsDiscountAvailable(Gateway $gateway): string
    {
        return GatewayConfigs::isDiscountAvailable($gateway);
    }

    public function addThumbnail(Gateway $gateway): string
    {
        try {
            return Vite::asset("resources/assets/img/gateways/{$gateway->driver}.svg");
        } catch (\Exception $exception) {
            return Vite::asset("resources/assets/img/gateways/default.svg");
        }
    }
}

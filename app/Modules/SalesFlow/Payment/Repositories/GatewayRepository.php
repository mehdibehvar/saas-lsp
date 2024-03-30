<?php

namespace App\Modules\SalesFlow\Payment\Repositories;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Exceptions\Business\GatewayException;
use App\Repositories\BaseRepository;

class GatewayRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'driver' => 'like',
        'auth_info' => 'like',
    ];

    public function model()
    {
        return Gateway::class;
    }

    /**
     * @throws GatewayException
     */
    public function getDefault()
    {
        $gateway = $this
            ->where('is_active', '=', true)
            ->where('is_default', '=', true)
            ->first();

        if (!$gateway) {
            throw GatewayException::GatewayNotFound();
        }

        return $gateway;
    }
}

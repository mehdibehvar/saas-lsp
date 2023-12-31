<?php

namespace App\Modules\SalesFlow\Payment\Repositories;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use Prettus\Repository\Eloquent\BaseRepository;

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
}

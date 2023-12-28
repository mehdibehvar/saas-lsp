<?php

namespace App\Modules\SalesFlow\Payment\Repositories;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use Prettus\Repository\Eloquent\BaseRepository;

class PaymentRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'cart_id' => '=',
		'gateway_id' => '=',
		'amount' => '=',
		'source_device' => 'in',
		'ip' => 'like',
	];

    public function model()
    {
        return Payment::class;
    }
}

<?php

namespace App\Core\Location\Repositories;

use App\Core\Location\Entities\Address;
use Prettus\Repository\Eloquent\BaseRepository;

class AddressRepository extends BaseRepository
{
    protected $fieldSearchable = [
		'id' => '=',
		'user_id' => '=',
		'receiver_name' => 'like',
		'is_verified' => 'like',
	];

    public function model()
    {
        return Address::class;
    }
}

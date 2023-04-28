<?php

namespace App\Core\Location\Validators\API\V1;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Location\Http\Rules\LatitudeRule;
use App\Core\Location\Http\Rules\LongitudeRule;

class CreateAddressValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'city_id' => 'required|exists:location_cities,id',
            'receiver_name' => 'required|string|max:50',
            'receiver_mobile' => 'required|string|regex:/^09[0-9]{9}$/',
            'address' => 'required',
            'postal_code' => 'required|numeric',
            'latitude' => ["required", new LatitudeRule],
            "longitude" => ['required', new LongitudeRule],
        ];
    }
}

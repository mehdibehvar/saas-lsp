<?php

namespace App\Core\Location\Validators;

use App\Core\General\Contracts\EntityValidator;

class CreateOrUpdateAddressValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'address_id' => 'nullable|exists:location_addresses,id',
            'user_id' => 'required|exists:users,id',
            'city_id' => 'required|exists:location_cities,id',
            'receiver_name' => 'required|string|max:50',
            'receiver_mobile' => 'required|string|regex:/^09[0-9]{9}$/',
            'address' => 'required',
            'postal_code' => 'required|numeric',
            'latitude' => ["required", "regex:/^[-]?((([0-8]?[0-9])(\.(\d{1,8}))?)|(90(\.0+)?))$/"],
            "longitude" => ['required', "regex:/^[-]?((((1[0-7][0-9])|([0-9]?[0-9]))(\.(\d{1,8}))?)|180(\.0+)?)$/"
            ],
            'is_verified' => 'required',
        ];
    }
}

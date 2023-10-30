<?php

namespace App\Core\Location\Utilities;

class Address
{
    public static function toString(array $address): string
    {
        return trans('location::address.address.to_string', [
            'country' => $address['country']['name'] ?? '',
            'province' => $address['province']['name'] ?? '',
            'city' => $address['city']['name'] ?? '',
            'address' => $address['address'] ?? '',
            'postal_code' => $address['postal_code'] ?? '',
            'receiver_name' => $address['receiver_name'] ?? '',
            'receiver_mobile' => $address['receiver_mobile'] ?? '',
        ]);
    }
}

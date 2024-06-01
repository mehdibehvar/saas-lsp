<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Http\Requests\Web;

use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Country;
use App\Core\Location\Entities\Province;
use App\Core\User\Entities\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserAddressRequest extends FormRequest
{
    public function rules(): array
    {
        $userTable     = (new User())->getTable();
        $countryTable  = (new Country())->getTable();
        $provinceTable = (new Province())->getTable();
        $cityTable     = (new City())->getTable();

        return [
            'user_id'     => "required|numeric|exists:{$userTable},id",
            'country_id'  => "required|numeric|exists:{$countryTable},id",
            'province_id' => "required|numeric|exists:{$provinceTable},id",
            'city_id'     => "required|numeric|exists:{$cityTable},id",
            'address'     => 'nullable|string',
        ];
    }
}

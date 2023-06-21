<?php

namespace App\Core\Location\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Location\Entities\Address;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Province;
use App\Core\Location\Http\Filters\AddressFilter;
use App\Core\Location\Validators\CreateOrUpdateAddressValidator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function list(Request $request)
    {
        $addresses = (new AddressFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->with(['city', 'country', 'province', 'user'])
            ->latest()
            ->paginate();

        return WebResponse::view(
            'modules.core.location.address.list',
            get_defined_vars()
        );
    }

    public function save(Request $request)
    {
        $storeAddressValidator = CreateOrUpdateAddressValidator::validateOrFail($request->all());
        $addressItem = $storeAddressValidator->validated();
        $addressItem = $this->getArr($request, $addressItem);
        if ($request->filled('address_id')) {
            $address = Address::find($request->get('address_id'));
            $address->update($addressItem);
        } else {
            Address::create($addressItem);
        }
        return JsonResponse::success('آدرس با موفقیت ذخیره شد.');
    }


    public function delete($id)
    {
        $address = Address::find($id);
        $address->delete();
        return JsonResponse::success('آدرس با موفقیت حذف شد.');
    }

    /**
     * @param Request $request
     * @param array|null $addressItem
     * @return array|null
     */
    public function getArr(Request $request, ?array $addressItem): ?array
    {
        $city = City::find($request->get('city_id'));
        $province = Province::find($city->province_id);
        $addressItem['province_id'] = $city->province_id;
        $addressItem['country_id'] = $province->country_id;
        return $addressItem;
    }
}

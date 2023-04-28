<?php

namespace App\Core\Location\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Province;
use App\Core\Location\Http\Filters\AddressFilter;
use App\Core\Location\Http\Resources\API\V1\AddressResource;
use App\Core\Location\Validators\API\V1\CreateAddressValidator;
use App\Core\Location\Validators\API\V1\UpdateAddressValidator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function list(Request $request)
    {
        $addresses = (new AddressFilter)
            ->select(['*'])
            ->search($request->get('s'))
            ->byUserId(auth()->id())
            ->isVerified()
            ->with(['city','country','province'])
            ->latest()
            ->paginate();

        return AddressResource::collection($addresses);
    }

    public function create(Request $request)
    {
        $storeAddressValidator = CreateAddressValidator::validateOrFail($request->all());
        $addressItem = $storeAddressValidator->validated();
        $addressItem = $this->getArr($request, $addressItem);
        auth()->user()->addresses()->create($addressItem);
        return JsonResponse::success('آدرس با موفقیت ذخیره شد.');
    }

    public function edit($id)
    {
        $address = auth()->user()->addresses()->findOrFail($id);
        return AddressResource::make($address);
    }

    public function update(Request $request, $id)
    {
        $address = auth()->user()->addresses()->findOrFail($id);
        $updateAddressValidators = UpdateAddressValidator::validateOrFail($request->all());
        $addressItem = $updateAddressValidators->validated();
        $addressItem = $this->getArr($request, $addressItem);
        $address->update($addressItem);

        return JsonResponse::success('آدرس با موفقیت ویرایش شد.');

    }

    public function delete($id)
    {
        $address = auth()->user()->addresses()->findOrFail($id);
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

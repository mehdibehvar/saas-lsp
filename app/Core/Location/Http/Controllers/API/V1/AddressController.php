<?php

namespace App\Core\Location\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Province;
use App\Core\Location\Http\Filters\AddressFilter;
use App\Core\Location\Http\Resources\API\V1\AddressResource;
use App\Core\Location\Validators\API\V1\CreateAddressValidator;
use App\Core\Location\Validators\API\V1\UpdateAddressValidator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $addressesFilter = (new AddressFilter());

        $addressesFilter->select(['*'])
            ->search($request->get('s'))
            ->byUserId(auth()->id())
            ->isVerified()
            ->with(['city', 'country', 'province'])
            ->latest();

        $addresses = $apiDTO->filterInstance($addressesFilter);

        if ($request->has('order_by')) {
            $addresses = $addresses->orderBy('id', $request->get('order_by'));
        } else {
            $addresses = $addresses->orderByDesc('id');
        }

        return JsonResponse::success('', AddressResource::collection($addresses->get()));
    }

    public function create(Request $request)
    {
        $storeAddressValidator = CreateAddressValidator::fromRequest($request->all());

        if ($storeAddressValidator->hasErrors() or $storeAddressValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($storeAddressValidator->errorsForApi()[0]);
        }
        try {
            $addressItem = $storeAddressValidator->validated();
            $addressItem = $this->getArr($request, $addressItem);
            auth()->user()->addresses()->create($addressItem);

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
        return JsonResponse::success('آدرس با موفقیت ذخیره شد.');
    }

    public function edit($id, Request $request)
    {
        $address = auth()->user()->addresses()->findOrFail($id);
        $address->load('city', 'province', 'country');

        return JsonResponse::success('', AddressResource::make($address));
    }

    public function update(Request $request, $id)
    {
        $address = auth()->user()->addresses()->findOrFail($id);

        $updateAddressValidators = UpdateAddressValidator::fromRequest($request->all());

        if ($updateAddressValidators->hasErrors() or $updateAddressValidators->hasCustomError()) {
            return JsonResponse::unprocessableEntity($updateAddressValidators->errorsForApi()[0]);
        }

        try {
            $addressItem = $updateAddressValidators->validated();
            $addressItem = $this->getArr($request, $addressItem);
            $address->update($addressItem);

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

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

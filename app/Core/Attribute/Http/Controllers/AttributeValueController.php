<?php

namespace App\Core\Filter\Http\Controllers;

use App\Core\Filter\Entities\Attribute;
use App\Core\Filter\Entities\AttributeValue;
use App\Core\Filter\Enums\FilterEntity;
use App\Core\Filter\Enums\AttributeType;
use App\Core\Filter\Http\Filters\AttributeFilter;
use App\Core\Filter\Validators\CreateOrUpdateFilterValidator;
use App\Core\Filter\Validators\CreateOrUpdateFilterValueValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Location\Entities\Address;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Province;
use App\Core\Location\Http\Filters\AddressFilter;
use App\Core\Location\Validators\CreateOrUpdateAddressValidator;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttributeValueController extends Controller
{

    public function save(Request $request)
    {
        $storeFilterValueValidator = CreateOrUpdateFilterValueValidator::validateOrFail($request->all());
        $valueItem = $storeFilterValueValidator->validated();
        if ($request->filled('filter_value_id')) {
            $value = AttributeValue::find($request->get('filter_value_id'));
            $value->update($valueItem);
        } else {
            $value = AttributeValue::create($valueItem);
        }
        return JsonResponse::success('مقدار فیلتر موفقیت ذخیره شد.');
    }

    public function delete($id)
    {
        $filterValue = AttributeValue::findOrFail($id);
        $filterValue->delete();
        return JsonResponse::success('مقدار فیلتر با موفقیت حذف شد.');
    }
}

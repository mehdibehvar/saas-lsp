<?php

namespace App\Core\Attribute\Http\Controllers;

use App\Core\Attribute\Entities\AttributeValue;
use App\Core\Attribute\Validators\CreateOrUpdateAttributeValueValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttributeValueController extends Controller
{

    public function save(Request $request)
    {
        $storeAttributeValueValidator = CreateOrUpdateAttributeValueValidator::validateOrFail($request->all());
        $valueItem = $storeAttributeValueValidator->validated();
        if ($request->filled('attribute_value_id')) {
            $value = AttributeValue::find($request->get('attribute_value_id'));
            $value->update($valueItem);
        } else {
            $value = AttributeValue::create($valueItem);
        }
        return JsonResponse::success('مقدار ویژگی با موفقیت ذخیره شد.');
    }

    public function delete($id)
    {
        $filterValue = AttributeValue::findOrFail($id);
        $filterValue->delete();
        return JsonResponse::success('مقدار ویژگی با موفقیت حذف شد.');
    }
}

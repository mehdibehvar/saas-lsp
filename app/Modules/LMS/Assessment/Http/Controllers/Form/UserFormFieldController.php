<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Form;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Assessment\Entities\Form\FormField;
use App\Modules\LMS\Assessment\Entities\Form\FormFieldValue;
use App\Modules\LMS\Assessment\Services\FormValidation;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Request;

class UserFormFieldController extends Controller
{
    public function welcome(Request $request, $itemId)
    {
        $item = ProductItem::with('product')->find($itemId);
        $user = UserService::user();

        return WebResponse::view('app.assessment.form.welcome', compact('item', 'user'));
    }

    public function getFormFields(Request $request, $itemId, $currentOrder)
    {
        $productItem = ProductItem::with('product')->find($itemId);
        if (!$productItem) {
//            FlashMessage::error('فرم یافت نشد');
            return WebResponse::redirectBack();
        }
        if (!is_numeric($currentOrder)) {
//            FlashMessage::error('ترتیب اشتباه است');
            return WebResponse::redirectBack();
        }

        $fields = $productItem->fields()->whereIn('order', [$currentOrder, 0])->orderBy('order', 'desc')->get();
        $allFormFields = $productItem->fields()->where('order', '!=', 0)->orderBy('order')->groupBy('order')->get();

        return WebResponse::view('app.assessment.form.screen', compact('fields', 'productItem', 'itemId', 'currentOrder', 'allFormFields'));
    }

    public function saveFormData(Request $request, $itemId, $currentOrder)
    {
        $productItem = ProductItem::with('product')->find($itemId);
        if (!$productItem) {
//            FlashMessage::error('فرم یافت نشد');
            return WebResponse::redirectBack();
        }

        try {
            foreach ($request->request->all() as $fieldName => $fieldValue) {
                $fieldNameParams = explode('|', $fieldName);
                $formField = FormField::where('id', $fieldNameParams[0])->first();

                if ($formField->properties->hasValidationRoles()) {
                    $validation = new FormValidation($formField->properties->getValidationRoles(), $fieldValue, $formField);
                    $validation->validate();
                }

                $formFieldValue = FormFieldValue::where('field_id', $formField->id)->first();
                if (!$formFieldValue) {
                    $formFieldValue = FormFieldValue::new($formField->id, [
                        $fieldNameParams[1] => $fieldValue,
                    ]);
                    $formFieldValue->save();
                }
                $formFieldValue->answer($fieldNameParams[0], $fieldValue);
            }

        } catch (\Exception $e) {
            return WebResponse::redirectBack();
        }

        $notAnsweredFields = FormField::getNotAnsweredFields($productItem->id);
        if (!is_null($notAnsweredFields->first())) {
            return WebResponse::redirect("/app/form/{$itemId}/field/{$notAnsweredFields->first()->order}");
        }

        $currentField = $productItem->fields()->where('order', $currentOrder)->first();
        $nextField = $currentField->next();
        # Check if current field is the last one
        if (is_null($nextField)) {
            return WebResponse::redirect("/app/form/{$itemId}/finish");
        }

        return WebResponse::redirect("/app/form/{$itemId}/field/{$nextField->order}");
    }

    public function finish(Request $request, $itemId)
    {
        $item = ProductItem::with('product')->find($itemId);
        if (!$itemId) {
//            FlashMessage::warning('همچین آیتمی وجود ندارد');
            return WebResponse::redirectBack();
        }
        $user = UserService::user();

        return WebResponse::view('app.assessment.form.finish', compact('item', 'user'));
    }
}

<?php

namespace App\Core\Platform\Quickbar\Validators;

use App\Core\General\Contracts\EntityValidator;

class QuickLinkValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'type' => 'required|in:menu,custom',
            'menu_item' => 'required_if:type,menu|string',
            'icon_class' => 'required_if:type,custom|string',
            'title' => 'required_if:type,custom|string',
            'url' => 'required_if:type,custom|string',
            'is_external' => 'nullable|in:0,1',
            'is_global' => 'nullable|in:on',
        ];
    }

    public function messages(): array
    {
        return [
            'menu_item.required_if' => 'لطفا آیتم مورد نظر خود را انتخاب کنید.',
            'icon_class.required_if' => 'لطفا آیکون لینک را انتخاب کنید.',
            'title.required_if' => 'لطفا عنوان لینک را وارد کنید.',
            'url.required_if' => 'لطفا آدرس لینک وارد کنید.',
        ];
    }
}

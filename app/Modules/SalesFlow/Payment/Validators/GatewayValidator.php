<?php

namespace App\Modules\SalesFlow\Payment\Validators;

use App\Core\General\Contracts\EntityValidator;

class GatewayValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_en' => 'required|string|max:128',
            'name_fa' => 'required|string|max:256',
            'driver' => 'required|in:'. implode(',',array_keys(config('payment.persian_map'))),
            'is_active' => 'nullable|in:on',
            'auth_info' => 'required|string',
        ];
    }

    public function hasCustomError(): bool
    {
        foreach (preg_split('/\n|\r/', $this->get('auth_info'), -1, PREG_SPLIT_NO_EMPTY) as $item) {
            if (empty($item)) {
                continue;
            }
            if (! str_contains($item, ':')) {
                $this->setError('اطلاعات ورود به درگاه را با فرمت درست وارد کنید.');

                return true;
            }
        }

        return false;
    }
}

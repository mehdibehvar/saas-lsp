<?php

namespace App\Modules\LMS\Product\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;
use App\Modules\LMS\Product\Enums\CertificationAction;
use App\Modules\LMS\Product\Services\CertificationAction\CertificationActionManager;

class CertificationStoreRequest extends BaseRequest
{
    public function rules()
    {
        return [
            'action' => ['required', 'in:'.CertificationAction::toString()],
        ];
    }

    public function withValidator($validator)
    {
        try {
            if (! $this->action || ! CertificationAction::fromName($this->action)) {
                return;
            }
        } catch (\Throwable $e) {
            return;
        }

        $validation = resolve(CertificationActionManager::class, ['actionName' => $this->action])->validate();

        if ($this->routeIs('*.store')) {
            $validation->isStore();
        }

        $validator->addRules($validation->rules());
        $validator->setCustomMessages($validation->messages());
        $validator->addCustomAttributes($validation->attributes());
    }

    public function attributes()
    {
        return [
            'action' => 'اقدام',
        ];
    }
}

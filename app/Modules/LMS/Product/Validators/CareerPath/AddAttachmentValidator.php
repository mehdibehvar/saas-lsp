<?php

namespace App\Modules\LMS\Product\Validators\CareerPath;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\LMS\Product\Enums\CareerPathAttachmentType;

class AddAttachmentValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'content' => 'required',
            'type' => 'required|in:voice,text',
            'attachment_id' => 'nullable|numeric',
            'user_id' => 'nullable|exists:users,id',
        ];
    }

    public function hasCustomError(): bool
    {
        if ($this->requestData['type'] == CareerPathAttachmentType::Voice->value) {
            $data = json_decode($this->requestData['content']);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->setError('صوت به درستی ارسال نشده است');
                return true;
            }
        }

        if ($this->requestData['type'] == CareerPathAttachmentType::Text->value
            and !is_string($this->requestData['content'])) {
            $this->setError('متن به درستی ارسال نشده است');

            return true;
        }

        return false;
    }
}

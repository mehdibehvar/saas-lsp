<?php

namespace App\Modules\Support\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\Json;

class TopicWithWhiteListValidator extends EntityValidator
{
    private array $acceptedWiths = [
        'replies',
        'replies.replier',
        'creator',
        'community',
        'entity',
        'last_replier',
        'resolver',
        'attachments',
    ];

    public function rules(): array
    {
        return [
            'with' => 'nullable',
        ];
    }

    public function hasCustomError(): bool
    {
        if (empty($this->requestData['with'])) {
            return false;
        }

        foreach ($this->requestData['with'] as $item) {
            if (!in_array($item, $this->acceptedWiths)) {
                $this->setError(sprintf("%s معتبر نیست", $item));
                return true;
            }
        }

        return false;
    }
}

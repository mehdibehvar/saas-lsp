<?php

namespace App\Modules\Marketing\Campaign\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\ShortLink\Enums\ShortLinkSource;

class CampaignShortLinkValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'sources' => 'required|array',
            'sources.*' => 'string|in:' . implode(',', array_column(ShortLinkSource::cases(), 'value')),
        ];
    }
}

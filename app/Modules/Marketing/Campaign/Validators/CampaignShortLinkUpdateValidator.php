<?php

namespace App\Modules\Marketing\Campaign\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\ShortLink\Enums\ShortLinkSource;

class CampaignShortLinkUpdateValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'short_link_id' => 'required',
            'source' => 'sometimes|string|in:' . implode(',', array_column(ShortLinkSource::cases(), 'value')),
        ];
    }
}

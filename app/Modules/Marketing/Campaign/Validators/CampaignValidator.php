<?php

namespace App\Modules\Marketing\Campaign\Validators;

use App\Core\General\Contracts\EntityValidator;

class CampaignValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:256',
            'slug' => 'required|string|max:191',
            'landing_url' => 'required|url|max:512',
            'description' => 'nullable|string|max:1024',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date',
            'is_active' => 'nullable|in:on',
        ];
    }
}

<?php

namespace App\Modules\Support\Validators;

use Illuminate\Validation\Rule;
use App\Core\General\Contracts\EntityValidator;

class CommunityValidator extends EntityValidator
{
    public function rules(): array
    {
        $community = request()->route('community');

        return [
            'slug' => [
                'required', 'max:256',
                Rule::unique('support_communities', 'slug')->ignore($community->id ?? null),
            ],
            'name_en' => 'required|string|max:256',
            'name_fa' => 'required|string|max:512',
            'parent' => 'nullable|integer|exists:support_communities,id',
            'icon_code' => 'nullable|string|max:4096',
            'description' => 'nullable|string',
            'is_active' => 'nullable|in:on',
            'unique_id' => 'string|size:32',
        ];
    }
}

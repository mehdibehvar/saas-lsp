<?php

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Validation\Rule;

class CreateHookValidator extends EntityValidator
{
    public function rules(): array
    {
        $validHookStatus = collect(HookStatus::cases())->pluck('value')->toArray();
        return [
            'title_fa' => 'required|min:2',
            'title_en' => 'required|min:2',
            'slug' => 'required|unique:cms_hooks,slug',
            'persona_ids' => 'required|exists:core_personas,id',
            'status' => ['required', Rule::in($validHookStatus)],
            'description' => 'required',
            'file' => 'required',
            'banner' => 'required',
            'information' => 'required|array',
            'tags' => 'nullable|exists:core_terms,id',
            'categories' => 'nullable|exists:core_terms,id',
            'main_category' => 'required|exists:core_terms,id',
        ];
    }
}

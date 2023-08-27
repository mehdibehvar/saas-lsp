<?php

namespace App\Modules\Gamification\Badge\Validators;

use App\Core\General\Contracts\EntityValidator;

class BadgeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'badge_group' => 'required|string|max:256',
            'order_in_group' => 'required|numeric',
            'is_active' => 'nullable|in:on',
            'icon_image' => 'nullable',
            'icon_code' => 'nullable|string',
            // payload properties
            'payload' => 'required|array',
            'payload.title' => 'required|string|max:512',
            'payload.description' => 'nullable|string|max:4096',
            // assignment conditions
            'assignment_conditions' => 'nullable|array',
            'assignment_conditions.required_units' => 'required_with:assignment_conditions|array',
            'assignment_conditions.required_units.*' => 'numeric',
            'assignment_conditions.positions' => 'required_with:assignment_conditions|array',
            'assignment_conditions.positions.*' => 'string|exists:hr_positions,name_en',
        ];
    }

    public function hasCustomError(): bool
    {

        $conditions = $this->get('assignment_conditions');
        if ($conditions) {
            $requiredUnits = $conditions['required_units'] ?? [];
            foreach ($requiredUnits as $unit => $value) {
                if (is_null($value)) {
                    $this->setError('چند واحد به ازای واحد انتخاب شده را وارد کنید.');

                    return true;
                }
            }
        }

        return false;
    }
}

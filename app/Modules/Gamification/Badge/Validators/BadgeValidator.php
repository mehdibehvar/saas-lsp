<?php

namespace App\Modules\Gamification\Badge\Validators;

use App\Core\General\Contracts\EntityValidator;

class BadgeValidator extends EntityValidator
{
    public function rules(): array
    {
        $badge = request()->route('badge');
        $is_image_required = ! $badge || ! $badge->exists;

        return [
            'name_fa' => 'required|string|max:512',
            'name_en' => 'required|string|max:256',
            'badge_group' => 'required|string|max:256',
            'order_in_group' => 'required|numeric',
            'is_active' => 'nullable|in:on',
            'icon_image' => $is_image_required ? 'required' : 'nullable',
            'icon_code' => 'required|string',
            // payload properties
            'payload' => 'required|array',
            'payload.title' => 'required|string|max:512',
            'payload.description' => 'required|string|max:4096',
            // assignment conditions
            'assignment_conditions' => 'nullable|array',
            'assignment_conditions.required_units' => 'required_with:assignment_conditions|array',
            'assignment_conditions.required_units.*' => 'numeric',
            'assignment_conditions.roles' => 'required_with:assignment_conditions|array',
            'assignment_conditions.roles.*' => 'string|exists:user_roles,name_en',
        ];
    }

    public function hasCustomError(): bool
    {

        $conditions = request('assignment_conditions');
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

<?php

namespace App\Modules\Gamification\Validators;

use App\Core\General\Contracts\EntityValidator;

class BadgeValidator extends EntityValidator
{
    public function rules(): array
    {
        $badge = request()->route('gamificationBadge');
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
            'assignment_conditions.valid_units' => 'required_with:assignment_conditions|array',
            'assignment_conditions.valid_units.*' => 'numeric|exists:gamification_units.id',
            'assignment_conditions.equivalent_unit' => 'required_with:assignment_conditions|array',
            'assignment_conditions.valid_units.*' => 'numeric',
            'assignment_conditions.roles' => 'required_with:assignment_conditions|array',
            'assignment_conditions.roles.*' => 'string|exists:user_roles,name_en',
        ];
    }

    public function hasCustomError(): bool
    {

        $conditions = request('assignment_conditions');
        if ($conditions) {
            $valid_units = $conditions['valid_units'] ?? [];
            $equivalent_unit = $conditions['equivalent_unit'] ?? [];
            foreach ($valid_units as $unit) {
                if (! in_array($unit, array_keys($equivalent_unit)) || is_null($equivalent_unit[$unit])) {
                    $this->setError('چند واحد به ازای واحد انتخاب شده را وارد کنید.');

                    return true;
                }
            }
        }

        return false;
    }
}

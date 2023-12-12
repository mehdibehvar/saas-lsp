<?php

namespace App\Core\BI\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\BI\Entities\Dashboard;
use Illuminate\Validation\Rule;

class DashboardValidator extends EntityValidator
{
    public function rules(): array
    {
        /** @var Dashboard|null $dashboard */
        $dashboard = request()->route('dashboard');

        return [
            'slug' => [
                'required', 'string', 'max:256',
                Rule::unique('bi_dashboards', 'slug')->ignore($dashboard?->id)
            ],
            'name_en' => 'required|string|max:256',
            'name_fa' => 'required|string|max:512',
            'order' => 'required|numeric',
            'is_active' => 'nullable|in:on',
            'allowed_roles' => 'nullable|array',
            'allowed_roles.*' => 'string|exists:hr_positions,name_en',
            'allowed_users' => 'nullable|array',
            'allowed_users.*' => 'numeric|exists:users,id',
            'widgets' => 'required|array',
            'widgets.*' => 'numeric|exists:bi_widgets,id',
        ];
    }
}

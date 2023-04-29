<?php

namespace App\Modules\Gamification\Shared\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Access\Entities\Role;
use Illuminate\View\Component;

class SectionRoleSelector extends Component
{
    public function __construct(protected array $selectedRoles, protected string $inputName)
    {
    }

    public function render()
    {
        $roles = Role::query()->pluck('name_fa', 'name_en');

        return WebResponse::appView('modules.gamification.shared.section-role-selector', [
            'selectedRoles' => $this->selectedRoles,
            'inputName' => $this->inputName,
            'roles' => $roles,
        ]);
    }
}

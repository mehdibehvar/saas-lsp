<?php

namespace App\Modules\Dashboard\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\Dashboard\Entities\Widget;
use Illuminate\View\Component;

class WidgetManager extends Component
{
    public function render()
    {
        $widgets = Widget::query()
            ->userHaveAccess(UserService::user())
            ->orderBy('order')
            ->get();
        $widgets = Widget::checkRequiredModules($widgets);

        return WebResponse::view(
            'modules.dashboard.components.widget-manager',
            compact('widgets')
        );
    }
}

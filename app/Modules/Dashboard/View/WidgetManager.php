<?php

namespace App\Modules\Dashboard\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\Dashboard\Entities\Widget;
use Illuminate\View\Component;

class WidgetManager extends Component
{
    public function render()
    {
        $widgets = Widget::query()
            ->orderBy('order')
            ->get();

        return WebResponse::view(
            'modules.dashboard.components.widget-manager',
            compact('widgets')
        );
    }
}

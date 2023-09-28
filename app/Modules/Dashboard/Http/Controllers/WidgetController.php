<?php

namespace App\Modules\Dashboard\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\Dashboard\Entities\Widget;
use Illuminate\Http\Request;

class WidgetController
{
    public function manage(Request $request)
    {
        $widgets = $request->get('widgets');

        Widget::query()
            ->whereIn('id', $widgets ?? [])
            ->update(['is_active' => 1]);

        Widget::query()
            ->whereNotIn('id', $widgets ?? [])
            ->update(['is_active' => 0]);

        return JsonResponse::success('ذخیره شد.');
    }
}

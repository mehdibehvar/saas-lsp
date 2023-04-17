<?php

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Http\Filters\ThemeFilter;
use App\Core\Platform\Validators\ThemeValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class ThemeController
{
    public function list(Request $request)
    {
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $themes = (new ThemeFilter)
            ->search($request->get('s'))
            ->mode($request->get('type'))
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

        return WebResponse::appView(
            'module.core.platform.theme.list',
            compact('themes')
        );
    }

    public function add()
    {
        return WebResponse::appView('module.core.platform.theme.form');
    }

    public function edit(Theme $theme)
    {
        return WebResponse::appView(
            'module.core.platform.theme.form',
            compact('theme')
        );
    }

    public function createOrUpdate(Theme $theme, Request $request)
    {
        $validator = ThemeValidator::validateOrFail($request->all());
        $data = $validator->only(['name_en', 'name_fa', 'mode']);
        $variables = $validator->only([
                                          'primary', 'secondary', 'success', 'warning', 'danger',
                                          'base_bg', 'base_color', 'stickybar_bg', 'stickybar_item_color',
                                          'stickybar_item_color_hover', 'stickybar_item_bg_hover',
                                          'sidebar_bg', 'sidebar_accordion_label_color', 'sidebar_accordion_label_color_hover',
                                          'sidebar_accordion_links_color', 'sidebar_accordion_links_bg_hover',
                                          'sidebar_links_hover_icon_color', 'section_bg', 'auth_bg', 'auth_bg_over',
                                          'base_gutter', 'btn_radius', 'input_radius', 'sidebar_accordion_links_radius',
                                      ]);

        $theme->created_by = UserService::userId();
        $theme->name_en = $data['name_en'];
        $theme->name_fa = $data['name_fa'];
        $theme->mode = $data['mode'];
        $theme->variables = $variables;
        $theme->version = $theme->exists ? ++$theme->version : 1;
        $theme->save();

        return JsonResponse::success(
            'تم مورد نظر با موفقیت ایجاد شد.',
            ['backUrl' => route('platform.theme.edit', $theme->id)]
        );
    }

    public function currentChange(Theme $theme)
    {
        $theme->is_current = true;
        $theme->save();

        Theme::query()
            ->where('mode', '=', $theme->mode->value)
            ->where('id', '!=', $theme->id)
            ->update(['is_current' => false]);

        return JsonResponse::success('تم مورد نظر با موفقیت فعال شد.');
    }

    public function delete(Theme $theme)
    {
        $theme->delete();

        return JsonResponse::success('تم مورد نظر با موفقیت حذف شد.');
    }
}

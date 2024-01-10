<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Platform\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Entities\Theme;
use App\Core\Platform\Enums\ThemeMode;
use App\Core\Platform\Http\Filters\ThemeFilter;
use App\Core\Platform\Validators\ThemeValidator;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ThemeController
{
    public function list(Request $request)
    {
        $themes = (new ThemeFilter())
            ->search($request->get('s'))
            ->mode($request->get('type'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.core.platform.theme.list',
            compact('themes')
        );
    }

    public function add()
    {
        return WebResponse::view('modules.core.platform.theme.form');
    }

    public function edit(Theme $theme)
    {
        return WebResponse::view(
            'modules.core.platform.theme.form',
            compact('theme')
        );
    }

    public function createOrUpdate(Theme $theme, Request $request)
    {
        $validator = ThemeValidator::validateOrFail($request->all());
        $data      = $validator->only(['name_en', 'name_fa', 'mode']);
        $variables = $validator->only([
            'primary', 'primary_85', 'primary_70', 'primary_60', 'primary_50',
            'primary_40', 'primary_30', 'primary_20', 'primary_15', 'primary_10',
            'primary_7', 'primary_5', 'primary_3', 'primary_2', 'primary_1',
            'secondary', 'secondary_85', 'secondary_70', 'secondary_60', 'secondary_50',
            'secondary_40', 'secondary_30', 'secondary_20', 'secondary_15', 'secondary_10',
            'secondary_7', 'secondary_5', 'secondary_3', 'secondary_2', 'secondary_1',
            'success', 'success_85', 'success_70', 'success_60', 'success_50',
            'success_40', 'success_30', 'success_20', 'success_15', 'success_10',
            'success_7', 'success_5', 'success_3', 'success_2', 'success_1',
            'warning', 'warning_85', 'warning_70', 'warning_60', 'warning_50',
            'warning_40', 'warning_30', 'warning_20', 'warning_15', 'warning_10',
            'warning_7', 'warning_5', 'warning_3', 'warning_2', 'warning_1',
            'danger', 'danger_85', 'danger_70', 'danger_60', 'danger_50',
            'danger_40', 'danger_30', 'danger_20', 'danger_15', 'danger_10',
            'danger_7', 'danger_5', 'danger_3', 'danger_2', 'danger_1',
            'base_bg', 'base_color', 'stickybar_bg', 'stickybar_item_color',
            'stickybar_item_color_hover', 'stickybar_item_bg_hover',
            'sidebar_bg', 'sidebar_accordion_label_color', 'sidebar_accordion_label_color_hover',
            'sidebar_accordion_links_color', 'sidebar_accordion_links_bg_hover',
            'sidebar_links_hover_icon_color', 'section_bg', 'auth_bg', 'auth_bg_over',
            'base_gutter', 'btn_radius', 'input_radius', 'sidebar_accordion_links_radius',
        ]);

        $theme->created_by   = UserService::userId();
        $theme->name_en      = $data['name_en'];
        $theme->name_fa      = $data['name_fa'];
        $theme->mode         = $data['mode'];
        $theme->variables    = $variables;
        $theme->rendered_css = $this->renderThemeVars($variables);
        $theme->version      = $theme->exists ? ++$theme->version : 1;
        $theme->save();
        Cache::forget('current-theme-' . $theme->mode->value);
        Cache::forget('is-show-theme-changer');

        return JsonResponse::success(
            'تم مورد نظر با موفقیت ایجاد شد.',
            ['backUrl' => route('platform.theme.edit', $theme->id)]
        );
    }

    public function currentChange(Theme $theme)
    {
        if ($theme->is_current) {
            $theme->is_current = false;
        } else {
            $theme->is_current = true;
            Theme::query()
                ->where('mode', '=', $theme->mode->value)
                ->where('id', '!=', $theme->id)
                ->update(['is_current' => false])
            ;
        }
        $theme->save();
        Cache::forget('is-show-theme-changer');
        Cache::forget('current-theme-' . ThemeMode::Light->value);
        Cache::forget('current-theme-' . ThemeMode::Dark->value);

        return JsonResponse::success('تم مورد نظر با موفقیت ' . ($theme->is_current ? 'فعال' : 'غیرفعال') . ' شد.');
    }

    public function duplicate(Theme $theme)
    {
        $newTheme               = new Theme();
        $newTheme->created_by   = $theme->created_by;
        $newTheme->name_en      = $theme->name_en;
        $newTheme->name_fa      = $theme->name_fa;
        $newTheme->mode         = $theme->mode;
        $newTheme->variables    = $theme->variables;
        $newTheme->rendered_css = $theme->rendered_css;
        $newTheme->version      = $theme->version;
        $newTheme->save();
        Cache::forget('current-theme-' . $theme->mode->value);
        Cache::forget('is-show-theme-changer');

        return JsonResponse::success(
            'تم مورد نظر با موفقیت کپی شد.',
            ['backUrl' => route('platform.theme.list')]
        );
    }

    public function delete(Theme $theme)
    {
        $theme->delete();

        return JsonResponse::success('تم مورد نظر با موفقیت حذف شد.');
    }

    private function renderThemeVars(array $variables)
    {
        $rendered = '<style>:root {';
        foreach ($variables as $attribute => $value) {
            if (str_contains($value, '--')) {
                $value = "var({$value})";
            }
            $attribute = str_replace('_', '-', $attribute);
            $rendered .= "--{$attribute}:{$value};";
        }
        $rendered .= '}</style>';

        return $rendered;
    }
}

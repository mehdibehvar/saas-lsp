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

namespace App\Core\BI\Http\Controllers;

use App\Core\BI\DTOs\DashboardDTO;
use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use App\Core\BI\Http\Filters\DashboardFilter;
use App\Core\BI\Services\DashboardService;
use App\Core\BI\Validators\DashboardValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;

class DashboardManagerController
{
    public function list(Request $request)
    {
        $dashboards = (new DashboardFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;
        Dashboard::loadAllowedRoles($dashboards->items());
        Dashboard::loadAllowedUsers($dashboards->items());

        return WebResponse::view(
            'modules.dashboard-manager.list',
            compact('dashboards')
        );
    }

    public function add()
    {
        $widgets = Widget::query()->get(['id', 'title', 'payload']);

        return WebResponse::view(
            'modules.dashboard-manager.form',
            compact('widgets')
        );
    }

    public function edit(Dashboard $dashboard)
    {
        $widgets = Widget::query()->get(['id', 'title', 'payload']);
        $dashboard->load(['widgets']);

        return WebResponse::view(
            'modules.dashboard-manager.form',
            compact('dashboard', 'widgets')
        );
    }

    public function createOrUpdate(Request $request, Dashboard $dashboard)
    {
        $validator = DashboardValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'slug', 'name_en', 'name_fa', 'order', 'widgets',
            'is_active', 'allowed_roles', 'allowed_users',
        ]);

        resolve(DashboardService::class)->updateOrCreate(new DashboardDTO(
            $data['slug'],
            $data['name_en'],
            $data['name_fa'],
            (int) $data['order'],
            isset($data['is_active']),
            $data['allowed_roles'] ?? [],
            $data['allowed_users'] ?? [],
            $data['widgets']
        ));

        return JsonResponse::success('داشبورد با موفقیت ذخیره شد.');
    }

    public function delete(Dashboard $dashboard)
    {
        resolve(DashboardService::class)->delete($dashboard->id);

        return JsonResponse::success('داشبورد با موفقیت حذف شد.');
    }
}

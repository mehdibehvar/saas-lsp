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

namespace App\Core\BI\Services;

use App\Core\BI\DTOs\DashboardDTO;
use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Repositories\DashboardRepository;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(
        private DashboardRepository $repository
    ) {
    }

    public function updateOrCreate(DashboardDTO $dto): Dashboard
    {
        $dashboard = $this->repository->updateOrCreate([
            'slug' => str($dto->slug)->slug()->value(),
        ], [
            'name_fa'       => $dto->nameFa,
            'name_en'       => $dto->nameEn,
            'order'         => $dto->order,
            'is_active'     => $dto->isActive,
            'allowed_roles' => $dto->allowedRoles,
            'allowed_users' => $dto->allowedUsers,
        ]);

        $widgets = [];
        foreach ($dto->widgets as $index => $widgetId) {
            $widgets[$widgetId] = [
                'order' => $index + 1,
            ];
        }

        if (!empty($widgets)) {
            $this->repository->syncWithoutDetaching($dashboard->id, 'widgets', $widgets);
        }

        return $dashboard;
    }

    public function delete(int $id): void
    {
        DB::beginTransaction();

        try {
            $this->repository->detach($id, 'widgets');
            $this->repository->delete($id);

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();

            throw $exception;
        }
    }
}

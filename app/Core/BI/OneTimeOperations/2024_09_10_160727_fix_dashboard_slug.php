<?php

declare(strict_types=1);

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

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Services\DashboardService;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class() extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asyncronously.
     */
    protected bool $async = false;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        Dashboard::query()->chunkById(100, static function ($dashboards): void {
            foreach ($dashboards as $dashboard) {
                try {
                    $dashboard->update([
                        'slug' => str($dashboard->slug)->slug()->value(),
                    ]);
                } catch (Illuminate\Database\QueryException $e) {
                    $errorCode = $e->errorInfo[1];
                    if ($errorCode == 1062) {
                        resolve(DashboardService::class)->delete($dashboard->id);
                    }
                }
            }
        });
    }
};

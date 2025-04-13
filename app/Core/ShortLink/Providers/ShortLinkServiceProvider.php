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

namespace App\Core\ShortLink\Providers;

use App\Core\ShortLink\Command\CreateShortLinkForEntitiesCommand;
use App\Core\ShortLink\Command\UpdateHookDownloadFileShortLink;
use App\Core\ShortLink\Command\UpdateShortLink;
use App\Core\ShortLink\Services\LinkStatistics\Contract\LinkStatisticsService;
use App\Core\ShortLink\Services\LinkStatistics\LinkStatistics;
use Illuminate\Support\ServiceProvider;

class ShortLinkServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(core_path('ShortLink/Database/Migrations'));
        $this->mergeConfigFrom(core_path('ShortLink/Config/shortLink.php'), 'shortLink');
        $this->commands([
            UpdateShortLink::class,
            UpdateHookDownloadFileShortLink::class,
            CreateShortLinkForEntitiesCommand::class,
        ]);
    }

    public function register(): void
    {
        $this->app->bind(LinkStatisticsService::class, LinkStatistics::class);
    }
}

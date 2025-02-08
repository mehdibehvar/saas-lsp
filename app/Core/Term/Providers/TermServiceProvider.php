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

namespace App\Core\Term\Providers;

use App\Core\Term\Services\Contracts\TermService;
use App\Core\Term\Services\TermServiceImpl;
use Illuminate\Support\ServiceProvider;

/**
 * Term Service Provider.
 *
 * Registers and bootstraps term-related services and their bindings
 * in the service container.
 *
 * @author Behnam Moradi
 */
class TermServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Term';

    /**
     * Register term-related services.
     *
     * @author Behnam Moradi
     */
    public function register(): void
    {
        $this->app->bind(TermService::class, TermServiceImpl::class);
    }

    /**
     * Bootstrap term-related services.
     *
     * @author Behnam Moradi
     */
    public function boot(): void
    {
        $this->loadTranslationsFrom(core_path('Term/Resources/lang/'), 'term');
    }
}

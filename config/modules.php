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

use App\Core\Access\Commands\InitRolesCommand;
use App\Core\General\Commands\Module\GenerateMetaDataCommand;
use App\Core\General\Commands\Module\ModuleMakeCommandAdapter;
use App\Core\General\Commands\Module\PersistModulesToTheTableCommand;
use App\Core\Platform\EntitiesMap\Commands\FetchEntitiesMap;
use App\Core\Platform\Event\Commands\FetchEvents;
use App\Services\DatabaseActivator;
use Nwidart\Modules\Activators\FileActivator;
use Nwidart\Modules\Commands;
use Nwidart\Modules\Commands\CommandMakeCommand;
use Nwidart\Modules\Commands\ComponentClassMakeCommand;
use Nwidart\Modules\Commands\ComponentViewMakeCommand;
use Nwidart\Modules\Commands\ControllerMakeCommand;
use Nwidart\Modules\Commands\DisableCommand;
use Nwidart\Modules\Commands\DumpCommand;
use Nwidart\Modules\Commands\EnableCommand;
use Nwidart\Modules\Commands\EventMakeCommand;
use Nwidart\Modules\Commands\FactoryMakeCommand;
use Nwidart\Modules\Commands\InstallCommand;
use Nwidart\Modules\Commands\JobMakeCommand;
use Nwidart\Modules\Commands\LaravelModulesV6Migrator;
use Nwidart\Modules\Commands\ListCommand;
use Nwidart\Modules\Commands\ListenerMakeCommand;
use Nwidart\Modules\Commands\MailMakeCommand;
use Nwidart\Modules\Commands\MiddlewareMakeCommand;
use Nwidart\Modules\Commands\MigrateCommand;
use Nwidart\Modules\Commands\MigrateRefreshCommand;
use Nwidart\Modules\Commands\MigrateResetCommand;
use Nwidart\Modules\Commands\MigrateRollbackCommand;
use Nwidart\Modules\Commands\MigrateStatusCommand;
use Nwidart\Modules\Commands\MigrationMakeCommand;
use Nwidart\Modules\Commands\ModelMakeCommand;
use Nwidart\Modules\Commands\ModuleDeleteCommand;
use Nwidart\Modules\Commands\NotificationMakeCommand;
use Nwidart\Modules\Commands\PolicyMakeCommand;
use Nwidart\Modules\Commands\ProviderMakeCommand;
use Nwidart\Modules\Commands\PublishCommand;
use Nwidart\Modules\Commands\PublishConfigurationCommand;
use Nwidart\Modules\Commands\PublishMigrationCommand;
use Nwidart\Modules\Commands\PublishTranslationCommand;
use Nwidart\Modules\Commands\RequestMakeCommand;
use Nwidart\Modules\Commands\ResourceMakeCommand;
use Nwidart\Modules\Commands\RouteProviderMakeCommand;
use Nwidart\Modules\Commands\RuleMakeCommand;
use Nwidart\Modules\Commands\SeedCommand;
use Nwidart\Modules\Commands\SeedMakeCommand;
use Nwidart\Modules\Commands\SetupCommand;
use Nwidart\Modules\Commands\TestMakeCommand;
use Nwidart\Modules\Commands\UnUseCommand;
use Nwidart\Modules\Commands\UpdateCommand;
use Nwidart\Modules\Commands\UseCommand;
use TimoKoerber\LaravelOneTimeOperations\Commands\OneTimeOperationsProcessCommand;

return [
    /*
    |--------------------------------------------------------------------------
    | Platform Namespace
    |--------------------------------------------------------------------------
    |
    | Default module namespace.
    |
    */

    'namespace' => 'App\Modules',

    /*
    |--------------------------------------------------------------------------
    | Platform Stubs
    |--------------------------------------------------------------------------
    |
    | Default module stubs.
    |
    */

    'stubs' => [
        'enabled' => false,
        'path'    => base_path('vendor/nwidart/laravel-modules/src/Commands/stubs'),
        'files'   => [
            //            'routes/web' => 'Routes/web.php',
            //            'routes/api' => 'Routes/web.php',
            'routes/web' => 'Shared/Routes/web.php',
            'routes/api' => 'Shared/Routes/web.php',
            //            'themes/index' => 'Resources/themes/index.blade.php',
            //            'themes/master' => 'Resources/themes/layouts/master.blade.php',
            //            'scaffold/config' => 'Config/config.php',
            'scaffold/config' => 'Shared/Config/config.php',
            'composer'        => 'composer.json',
            //            'assets/js/app' => 'Resources/assets/js/app.js',
            //            'assets/sass/app' => 'Resources/assets/sass/app.scss',
            //            'webpack' => 'webpack.mix.js',
            'package' => 'package.json',
        ],
        'replacements' => [
            'routes/web'      => ['LOWER_NAME', 'STUDLY_NAME'],
            'routes/api'      => ['LOWER_NAME'],
            'webpack'         => ['LOWER_NAME'],
            'json'            => ['LOWER_NAME', 'STUDLY_NAME', 'MODULE_NAMESPACE', 'PROVIDER_NAMESPACE'],
            'themes/index'    => ['LOWER_NAME'],
            'themes/master'   => ['LOWER_NAME', 'STUDLY_NAME'],
            'scaffold/config' => ['STUDLY_NAME'],
            'composer'        => [
                'LOWER_NAME',
                'STUDLY_NAME',
                'VENDOR',
                'AUTHOR_NAME',
                'AUTHOR_EMAIL',
                'MODULE_NAMESPACE',
                'PROVIDER_NAMESPACE',
            ],
        ],
        'gitkeep' => true,
    ],
    'paths' => [
        /*
        |--------------------------------------------------------------------------
        | modules path
        |--------------------------------------------------------------------------
        |
        | This path used for save the generated module. This path also will be added
        | automatically to list of scanned folders.
        |
        */

        'modules' => base_path('app/Modules'),

        'core' => base_path('app/Core'),
        /*
        |--------------------------------------------------------------------------
        | modules assets path
        |--------------------------------------------------------------------------
        |
        | Here you may update the modules assets path.
        |
        */

        'assets' => public_path('modules'),
        /*
        |--------------------------------------------------------------------------
        | The migrations path
        |--------------------------------------------------------------------------
        |
        | Where you run 'module:publish-migration' command, where do you publish the
        | the migration files?
        |
        */

        'migration' => base_path('database/migrations'),
        /*
        |--------------------------------------------------------------------------
        | Generator path
        |--------------------------------------------------------------------------
        | Customise the paths where the folders will be generated.
        | Set the generate key to false to not generate that folder
        */
        'generator' => [
            'shared' => [
                'path'     => 'Shared',
                'generate' => true,
            ],
            'config' => [
                'path'     => 'Shared/Config',
                'generate' => true,
            ],
            'routes' => [
                'path'     => 'Shared/Routes',
                'generate' => true,
            ],
            'services' => [
                'path'     => 'Shared/Services',
                'generate' => true,
            ],
            'controller' => [
                'path'     => 'Shared/Http/Controllers',
                'generate' => true,
            ],
            'model' => [
                'path'     => 'Shared/Entities',
                'generate' => true,
            ],
            'migration' => [
                'path'     => 'Shared/Database/Migrations',
                'generate' => true,
            ],
            'provider' => [
                'path'     => 'Providers',
                'generate' => true,
            ],
            'test' => [
                'path'     => 'Tests/Unit',
                'generate' => true,
            ],
            'test-feature' => [
                'path'     => 'Tests/Feature',
                'generate' => true,
            ],
            //            'config' => ['path' => 'Config', 'generate' => true],
            //            'command' => ['path' => 'Console', 'generate' => true],
            //            'migration' => ['path' => 'Database/Migrations', 'generate' => true],
            //            'seeder' => ['path' => 'Database/Seeders', 'generate' => true],
            //            'factory' => ['path' => 'Database/Factories', 'generate' => true],
            //            'model' => ['path' => 'Entities', 'generate' => true],
            //            'routes' => ['path' => 'Routes', 'generate' => true],
            //            'controller' => ['path' => 'Http/Controllers', 'generate' => true],
            //            'filter' => ['path' => 'Http/Middleware', 'generate' => true],
            //            'request' => ['path' => 'Http/Requests', 'generate' => true],
            //            'provider' => ['path' => 'Providers', 'generate' => true],
            //            'assets' => ['path' => 'Resources/assets', 'generate' => true],
            //            'lang' => ['path' => 'Resources/lang', 'generate' => true],
            //            'themes' => ['path' => 'Resources/themes', 'generate' => true],
            //            'test' => ['path' => 'Tests/Unit', 'generate' => true],
            //            'test-feature' => ['path' => 'Tests/Feature', 'generate' => true],
            //            'repository' => ['path' => 'Repositories', 'generate' => false],
            //            'event' => ['path' => 'Events', 'generate' => false],
            //            'listener' => ['path' => 'Actions', 'generate' => false],
            //            'policies' => ['path' => 'Policies', 'generate' => false],
            //            'rules' => ['path' => 'Rules', 'generate' => false],
            //            'jobs' => ['path' => 'Jobs', 'generate' => false],
            //            'emails' => ['path' => 'Emails', 'generate' => false],
            //            'notifications' => ['path' => 'Notifications', 'generate' => false],
            //            'resource' => ['path' => 'Transformers', 'generate' => false],
            //            'component-view' => ['path' => 'Resources/themes/components', 'generate' => false],
            //            'component-class' => ['path' => 'View/Components', 'generate' => false],
        ],

        'sub-module-generator' => [
            'config' => [
                'path'     => 'Config',
                'generate' => true,
            ],
            'command' => [
                'path'     => 'Console',
                'generate' => true,
            ],
            'migration' => [
                'path'     => 'Database/Migrations',
                'generate' => true,
            ],
            'seeder' => [
                'path'     => 'Database/Seeders',
                'generate' => true,
            ],
            'factory' => [
                'path'     => 'Database/Factories',
                'generate' => true,
            ],
            'model' => [
                'path'     => 'Entities',
                'generate' => true,
            ],
            'exceptions' => [
                'path'     => 'Exceptions',
                'generate' => true,
            ],
            'business-exceptions' => [
                'path'     => 'Exceptions/Business',
                'generate' => true,
            ],
            'technical-exceptions' => [
                'path'     => 'Exceptions/Technical',
                'generate' => true,
            ],
            'routes' => [
                'path'     => 'Routes',
                'generate' => true,
            ],
            'controller' => [
                'path'     => 'Http/Controllers',
                'generate' => true,
            ],
            'filter' => [
                'path'     => 'Http/Middleware',
                'generate' => true,
            ],
            'request' => [
                'path'     => 'Http/Requests',
                'generate' => true,
            ],
            //            'provider' => ['path' => 'Providers', 'generate' => true],
            //            'assets' => ['path' => 'Resources/assets', 'generate' => true],
            //            'lang' => ['path' => 'Resources/lang', 'generate' => true],
            //            'themes' => ['path' => 'Resources/themes', 'generate' => true],
            //            'test' => ['path' => 'Tests/Unit', 'generate' => true],
            //            'test-feature' => ['path' => 'Tests/Feature', 'generate' => true],
            //            'repository' => ['path' => 'Repositories', 'generate' => false],
            //            'event' => ['path' => 'Events', 'generate' => false],
            //            'listener' => ['path' => 'Actions', 'generate' => false],
            //            'policies' => ['path' => 'Policies', 'generate' => false],
            //            'rules' => ['path' => 'Rules', 'generate' => false],
            //            'jobs' => ['path' => 'Jobs', 'generate' => false],
            //            'emails' => ['path' => 'Emails', 'generate' => false],
            //            'notifications' => ['path' => 'Notifications', 'generate' => false],
            //            'resource' => ['path' => 'Transformers', 'generate' => false],
            //            'component-view' => ['path' => 'Resources/themes/components', 'generate' => false],
            //            'component-class' => ['path' => 'View/Components', 'generate' => false],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Package commands
    |--------------------------------------------------------------------------
    |
    | Here you can define which commands will be visible and used in your
    | application. If for example you don't use some of the commands provided
    | you can simply comment them out.
    |
    */
    'commands' => [
        CommandMakeCommand::class,
        ComponentClassMakeCommand::class,
        ComponentViewMakeCommand::class,
        ControllerMakeCommand::class,
        DisableCommand::class,
        DumpCommand::class,
        EnableCommand::class,
        EventMakeCommand::class,
        JobMakeCommand::class,
        ListenerMakeCommand::class,
        MailMakeCommand::class,
        MiddlewareMakeCommand::class,
        NotificationMakeCommand::class,
        ProviderMakeCommand::class,
        RouteProviderMakeCommand::class,
        InstallCommand::class,
        ListCommand::class,
        ModuleDeleteCommand::class,
        //        Commands\ModuleMakeCommand::class,
        ModuleMakeCommandAdapter::class,
        FactoryMakeCommand::class,
        PolicyMakeCommand::class,
        RequestMakeCommand::class,
        RuleMakeCommand::class,
        MigrateCommand::class,
        MigrateRefreshCommand::class,
        MigrateResetCommand::class,
        MigrateRollbackCommand::class,
        MigrateStatusCommand::class,
        MigrationMakeCommand::class,
        ModelMakeCommand::class,
        PublishCommand::class,
        PublishConfigurationCommand::class,
        PublishMigrationCommand::class,
        PublishTranslationCommand::class,
        SeedCommand::class,
        SeedMakeCommand::class,
        SetupCommand::class,
        UnUseCommand::class,
        UpdateCommand::class,
        UseCommand::class,
        ResourceMakeCommand::class,
        TestMakeCommand::class,
        LaravelModulesV6Migrator::class,

        GenerateMetaDataCommand::class,
        PersistModulesToTheTableCommand::class,
        InitRolesCommand::class,
        FetchEvents::class,
        OneTimeOperationsProcessCommand::class,
        FetchEntitiesMap::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Scan Path
    |--------------------------------------------------------------------------
    |
    | Here you define which folder will be scanned. By default will scan vendor
    | directory. This is useful if you host the package in packagist website.
    |
    */

    'scan' => [
        'enabled' => false,
        'paths'   => [
            base_path('vendor/*/*'),
        ],
    ],
    /*
    |--------------------------------------------------------------------------
    | Composer File Template
    |--------------------------------------------------------------------------
    |
    | Here is the config for composer.json file, generated by this package
    |
    */

    'composer' => [
        'vendor' => 'nwidart',
        'author' => [
            'name'  => 'Nicolas Widart',
            'email' => 'n.widart@gmail.com',
        ],
        'composer-output' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Caching
    |--------------------------------------------------------------------------
    |
    | Here is the config for setting up caching feature.
    |
    */
    'cache' => [
        'enabled'  => false,
        'driver'   => 'file',
        'key'      => 'laravel-modules',
        'lifetime' => 60,
    ],
    /*
    |--------------------------------------------------------------------------
    | Choose what laravel-modules will register as custom namespaces.
    | Setting one to false will require you to register that part
    | in your own Service Provider class.
    |--------------------------------------------------------------------------
    */
    'register' => [
        'translations' => true,
        /*
         * load files on boot or register method
         *
         * Note: boot not compatible with asgardcms
         *
         * @example boot|register
         */
        'files' => 'register',
    ],

    /*
    |--------------------------------------------------------------------------
    | Activators
    |--------------------------------------------------------------------------
    |
    | You can define new types of activators here, file, database etc. The only
    | required parameter is 'class'.
    | The file activator will store the activation status in storage/installed_modules
    */
    'activators' => [
        'file' => [
            'class'          => FileActivator::class,
            'statuses-file'  => base_path('modules_statuses.json'),
            'cache-key'      => 'activator.installed',
            'cache-lifetime' => 604800,
        ],
        'database' => [
            'class'          => DatabaseActivator::class,
            'cache-key'      => 'activator.installed',
            'cache-lifetime' => 604800,  // Optional: Caching the activation statuses
            'statuses-file'  => base_path('modules_statuses.json'),
        ],
    ],

     'activator' => 'file',
    //'activator' => 'database',
];

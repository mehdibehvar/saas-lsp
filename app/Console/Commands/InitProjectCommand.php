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

namespace App\Console\Commands;

use Illuminate\Console\Command;

class InitProjectCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'init:project';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize the project with default settings and data.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Initializing the project...');
        $this->call('key:generate');
        $this->call('mysql:createdb');
        $this->call('migrate:fresh');
        $this->call('db:seed', [
            '--class' => 'ProductionSeeder',
        ]);
        $this->call('optimize:clear');
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('route:clear');
        $this->call('view:clear');
        $this->call('fetch:events');
        $this->call('fetch:entitiesMap');
        $this->call('module:persist-to-table');

        $this->info('Running composer dump-autoload...');
        $output = shell_exec('composer dump-autoload');
        $this->info($output);
        $this->info('Composer dump-autoload completed.');

        $this->info('Project initialized successfully.');

        return Command::SUCCESS;
    }
}

<?php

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
        $this->call('migrate:fresh');
        $this->call('db:seed', ['--class' => 'ProductionSeeder']);
        $this->call('optimize:clear');
        $this->call('cache:clear');
        $this->call('config:clear');
        $this->call('route:clear');
        $this->call('view:clear');
        $this->call('fetch:event');
        $this->call('fetch:entitiesMap');

        $this->info('Running composer dump-autoload...');
        $output = shell_exec('composer dump-autoload');
        $this->info($output);
        $this->info('Composer dump-autoload completed.');

        $this->call('generate:key');
        $this->info('Project initialized successfully.');
        return Command::SUCCESS;
    }
}

<?php

namespace App\Core\General\Commands\Module;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

class PersistModulesToTheTableCommand extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'module:persist-to-table';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Persist all module in the table';


    public function handle(): int
    {
        $moduleName = $this->argument('name');

        $this->persistModules();

        return 1;
    }


    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['name', InputArgument::OPTIONAL, 'The name of module to persist.'],
        ];
    }

    protected function getOptions()
    {
        return [

        ];
        /*return [
            ['plain', 'p', InputOption::VALUE_NONE, 'Generate a plain module (without some resources).'],
            ['api', null, InputOption::VALUE_NONE, 'Generate an api module.'],
            ['web', null, InputOption::VALUE_NONE, 'Generate a web module.'],
            ['disabled', 'd', InputOption::VALUE_NONE, 'Do not enable the module at creation.'],
            ['force', null, InputOption::VALUE_NONE, 'Force the operation to run when the module already exists.'],
        ];*/
    }

    private function persistCoreModules()
    {
        $corePath = config('modules.paths.core');
        $scanDir = scandir($corePath);

        foreach ($scanDir as $file) {
            if (!is_dir($file)) {
                continue;
            }

            //TODO: extract data from the directory

            //TODO: Persist to database

        }
    }

    private function persistModules()
    {
        $modulesPath = config('modules.paths.modules');
        $scanDir = scandir($modulesPath);

        foreach ($scanDir as $file) {
            if (!is_dir($file)) {
                continue;
            }

            //TODO: extract data from the directory

            //TODO: Persist to database

        }
    }
}

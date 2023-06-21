<?php

namespace App\Core\General\Commands\Module;

use Nwidart\Modules\Commands\ModuleMakeCommand;
use Nwidart\Modules\Contracts\ActivatorInterface;
use Nwidart\Modules\Generators\ModuleGenerator;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

class ModuleMakeCommandAdapter extends ModuleMakeCommand
{
    public function handle(): int
    {
        $names = $this->argument('name');
        $submoduleName = $this->option('parent');

        $success = true;

        foreach ($names as $name) {
            if (!empty($submoduleName) or !is_null($submoduleName)) {
                $code = $this->createSubModule($name, $submoduleName);
                break;
            } else {
                $code = $this->createModule($name);
            }

            if ($code === E_ERROR) {
                $success = false;
            }
        }

        return $success ? 0 : E_ERROR;
    }

    protected function getArguments()
    {
        return [
            ['name', InputArgument::IS_ARRAY, 'The names of modules will be created.'],
        ];
    }

    protected function getOptions()
    {
        return [
            ['parent', null, InputOption::VALUE_REQUIRED, 'The parent module of this sub-module that will be created for'],
            ['plain', 'p', InputOption::VALUE_NONE, 'Generate a plain module (without some resources).'],
            ['api', null, InputOption::VALUE_NONE, 'Generate an api module.'],
            ['web', null, InputOption::VALUE_NONE, 'Generate a web module.'],
            ['disabled', 'd', InputOption::VALUE_NONE, 'Do not enable the module at creation.'],
            ['force', null, InputOption::VALUE_NONE, 'Force the operation to run when the module already exists.'],
        ];
    }

    private function getModuleType()
    {
        $isPlain = $this->option('plain');
        $isApi = $this->option('api');

        if ($isPlain && $isApi) {
            return 'web';
        }
        if ($isPlain) {
            return 'plain';
        } elseif ($isApi) {
            return 'api';
        } else {
            return 'web';
        }
    }

    private function createModule($name)
    {
        return with(new ModuleGenerator($name))
            ->setFilesystem($this->laravel['files'])
            ->setModule($this->laravel['modules'])
            ->setConfig($this->laravel['config'])
            ->setActivator($this->laravel[ActivatorInterface::class])
            ->setConsole($this)
            ->setComponent($this->components)
            ->setForce($this->option('force'))
            ->setType($this->getModuleType())
            ->setActive(!$this->option('disabled'))
            ->generate();
    }

    private function createSubModule($name, $submoduleName)
    {
        return with(new SubModuleGeneratorAdaptor(($name . DIRECTORY_SEPARATOR . $submoduleName)))
            ->setFilesystem($this->laravel['files'])
            ->setModule($this->laravel['modules'])
            ->setConfig($this->laravel['config'])
            ->setActivator($this->laravel[ActivatorInterface::class])
            ->setConsole($this)
            ->setComponent($this->components)
            ->setForce($this->option('force'))
            ->setType($this->getModuleType())
            ->setActive(!$this->option('disabled'))
            ->generate();
    }
}

<?php

namespace App\Core\General\Commands\Module;

use App\Core\Platform\Entities\Module;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;

class PersistModulesToTheTableCommand extends Command
{
    private array $submoduleNotNecessaryDirectories = [
        '.', '..',
        'composer.json', 'module.json', 'package.json', 'Utilities',
        'webpack.mix.js', 'Tests', 'Shared', 'Providers', 'Config',
        'Console', 'Database', 'Entities', 'Http', 'Resources', 'Routes', 'Unit', 'DTOs',
        'Enums', 'Events', 'Exception', 'Exceptions', 'Jobs', 'Listeners', 'Notifications',
        'Processors', 'Services', 'ThemeHelpers', 'Transformers', 'Validators', 'Policies',
    ];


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

        $this->persistCoreModules($moduleName);
        $this->persistModules($moduleName);

        return 1;
    }

    private function persistCoreModules($specificModule)
    {
        $coreModulePath = config('modules.paths.core');
        $coreModules = scandir($coreModulePath);

        //Removing the . and ..
        unset($coreModules[0], $coreModules[1]);

        $this->insertCoreModulesData($coreModules, $coreModulePath);
    }

    private function persistModules($specificModule)
    {
        $modulesPath = config('modules.paths.modules');
        $modules = scandir($modulesPath);

        //Removing the . and ..
        unset($modules[0], $modules[1]);

        $this->insertModulesData($modules, $modulesPath);
    }

    private function insertCoreModulesData(array $coreModules, string $coreModulePath): void
    {
        foreach ($coreModules as $module) {
            $fullModulePath = sprintf("%s%s%s", $coreModulePath, DIRECTORY_SEPARATOR, $module);
            if (!is_dir($fullModulePath) or in_array($module, ['Providers'])) {
                continue;
            }

            $moduleJsonFile = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'module.json');
            $moduleJsonData = [];
            if (file_exists($moduleJsonFile)) {
                $moduleJsonData = json_decode(file_get_contents($moduleJsonFile, 'module.json'), true);
            }

            $moduleJsonData = $this->persistData($module, $moduleJsonData, 'core');

            file_put_contents($moduleJsonFile, json_encode($moduleJsonData));
        }
    }

    private function insertModulesData(array $modules, string $modulesPath): void
    {
        foreach ($modules as $module) {

            $fullModulePath = sprintf("%s%s%s", $modulesPath, DIRECTORY_SEPARATOR, $module);

            if (!is_dir($fullModulePath)) {
                continue;
            }

            [$moduleJsonData, $moduleJsonFile] = $this->createModuleJsonData($fullModulePath, 'module');

            $moduleJsonData = $this->persistData($module, $moduleJsonData, 'module');

            file_put_contents($moduleJsonFile, json_encode($moduleJsonData));

            $this->insertSubModulesData($fullModulePath);
        }
    }

    private function insertSubModulesData(string $fullModulePath): void
    {
        $moduleInnerDirectories = scandir($fullModulePath);

        foreach ($moduleInnerDirectories as $directory) {
            if (in_array($directory, $this->submoduleNotNecessaryDirectories)) {
                continue;
            }

            $fullSubmodulePath = sprintf("%s%s%s%s%s", $modulesPath, DIRECTORY_SEPARATOR, $module, DIRECTORY_SEPARATOR, $directory);
            [$moduleJsonData, $moduleJsonFile] = $this->createModuleJsonData($fullSubmodulePath, 'sub_module');
            $this->persistData($directory, $moduleJsonData, 'sub_module');

            file_put_contents($moduleJsonFile, json_encode($moduleJsonData));

            $this->insertEntitiesData();
        }
    }

    private function insertEntitiesData()
    {
    }

    private function persistData($file, $moduleData, string $type): array
    {
        $moduleData['type'] = $type;
        $moduleData['name'] = $file;
        $moduleData['alias'] = strtolower($file);
        $moduleData['slug'] = $moduleData['alias'];
        $moduleData['name_en'] = $moduleData['name'];
        $moduleData['name_fa'] = $moduleData['name_fa'] ?? '';
        $moduleData['namespace'] = 'App\Core' . '\\' . $file;
        $moduleData['icon_class'] = $moduleData['icon_class'] ?? '';
        $moduleData['route_name'] = $moduleData['route_name'] ?? '';
        $moduleData['is_active'] = $moduleData['is_active'] ?? 1;

        Module::updateOrCreate(['slug' => $moduleData['slug']], [
            'type' => $moduleData['type'],
            'name_en' => $moduleData['name_en'],
            'name_fa' => $moduleData['name_fa'],
            'namespace' => $moduleData['namespace'],
            'icon_class' => $moduleData['icon_class'],
            'route_name' => $moduleData['route_name'],
            'description' => $moduleData['description'] ?? '',
            'is_active' => $moduleData['is_active'],
        ]);

        return $moduleData;
    }

    private function createModuleJsonData(string $fullModulePath, string $type): array
    {
        if ($type == 'module') {
            $moduleJsonFile = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'module.json');
        } elseif ($type == 'sub_module') {
            $moduleJsonFile = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'module.json');
        }
        $moduleJsonData = [];
        if (file_exists($moduleJsonFile)) {
            $moduleJsonData = json_decode(file_get_contents($moduleJsonFile, 'module.json'), true);
        }

        return [$moduleJsonData, $moduleJsonFile];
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
    }
}

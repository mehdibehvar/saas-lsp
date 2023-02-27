<?php

namespace App\Core\General\Commands\Module;

use App\Core\Platform\Entities\Module;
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

        $this->persistCoreModules($moduleName);
        $this->persistModules($moduleName);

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
    }

    private function persistCoreModules($specificModule)
    {
        $corePath = config('modules.paths.core');
        $scanDir = scandir($corePath);
        unset($scanDir[0], $scanDir[1]);

        foreach ($scanDir as $file) {
            $fullModulePath = sprintf("%s%s%s", $corePath, DIRECTORY_SEPARATOR, $file);
            if (!is_dir($fullModulePath) or in_array($scanDir, ['Providers'])) {
                continue;
            }

            $moduleJsonFile = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'module.json');
            $moduleJsonData = [];
            if (file_exists($moduleJsonFile)) {
                $moduleJsonData = json_decode(file_get_contents($moduleJsonFile, 'module.json'), true);
            }

            $moduleJsonData = $this->persistData($file, $moduleJsonData);

            file_put_contents($moduleJsonFile, json_encode($moduleJsonData));

        }
    }

    private function persistModules($specificModule)
    {
        $modulesPath = config('modules.paths.modules');
        $scanDir = scandir($modulesPath);
        unset($scanDir[0], $scanDir[1]);

        foreach ($scanDir as $file) {
            $fullModulePath = sprintf("%s%s%s", $modulesPath, DIRECTORY_SEPARATOR, $file);
            if (!is_dir($fullModulePath)) {
                continue;
            }

            $moduleJsonFile = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'module.json');
            $moduleJsonData = [];
            if (file_exists($moduleJsonFile)) {
                $moduleJsonData = json_decode(file_get_contents($moduleJsonFile, 'module.json'), true);
            }

            $moduleJsonData = $this->persistData($file, $moduleJsonData);

            file_put_contents($moduleJsonFile, json_encode($moduleJsonData));
        }
    }

    private function persistData($file, $moduleData): array
    {
        $moduleData['type'] = 'module';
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
}

<?php

namespace App\Core\General\Commands\Module;

use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use Illuminate\Console\Command;
use InvalidArgumentException;
use Symfony\Component\Console\Input\InputArgument;

class GenerateMetaDataCommand extends Command
{
    protected $name = 'module:generate-metadata';

    protected $description = 'Generates all modules metadata';

    private array $ignoreDirectories = [
        '.', '..',
        'composer.json', 'module.json', 'package.json', 'Utilities',
        'webpack.mix.js', 'Tests', 'Shared', 'Providers', 'Config', 'Traits',
        'Console', 'Database', 'Entities', 'Http', 'Resources', 'Routes', 'Enums',
        'Enums', 'Events', 'Exception', 'Exceptions', 'Jobs', 'Listeners', 'Notifications',
        'Processors', 'Services', 'ThemeHelpers', 'Transformers', 'Validators', 'Policies',
        'Migration', 'DataMigrator', 'ExecutionOrder.php', 'General', 'View', 'MigrationShahreBabak',
        'DTOs', 'Commands', 'OneTimeOperations', 'Repositories', 'Criteria', 'Excel', 'Utility', 'Observers',
        'Mappers', 'Logging',
    ];

    protected const CORE = 'core';
    protected const MODULE = 'module';
    protected const SUB_MODULE = 'sub_module';
    protected const ENTITY = 'entity';

    public function handle(): int
    {
        $moduleName = $this->argument('name');
        $this->cleanUp();
        $this->persistCoreModules($moduleName);
        $this->persistModules($moduleName);

        return 1;
    }

    private function persistCoreModules($specificModule)
    {
        $coreModulePath = config('modules.paths.core');
        $coreModules = scandir($coreModulePath);

        $core = Platform::firstOrCreate(['slug' => 'core', 'type' => self::MODULE], [
            'type' => self::MODULE,
            'name_en' => 'core',
            'name_fa' => 'مدیریت',
            'namespace' => 'App\\Core',
            'icon_class' => '',
            'route_name' => '',
            'description' => '',
            'is_active' => 1,
        ]);

        if (in_array('.', $coreModules) and in_array('..', $coreModules)) {
            //Removing the . and ..
            unset($coreModules[0], $coreModules[1]);
        }

        $this->insertCoreModulesData($coreModules, $coreModulePath, $core);
    }

    private function persistModules($specificModule)
    {
        $modulesPath = config('modules.paths.modules');
        $modules = scandir($modulesPath);

        if (in_array('.', $modules) and in_array('..', $modules)) {
            //Removing the . and ..
            unset($modules[0], $modules[1]);
        }


        $this->insertModulesData($modules, $modulesPath);
    }

    private function insertCoreModulesData(array $coreModules, string $coreModulePath, Platform $parent): void
    {
        $baseModuleNamespace = 'App\\Core';
        foreach ($coreModules as $module) {
            $fullModulePath = sprintf("%s%s%s", $coreModulePath, DIRECTORY_SEPARATOR, $module);
            if (!is_dir($fullModulePath) or in_array($module, ['Providers'])) {
                continue;
            }

            [$moduleJsonData, $moduleJsonFile] = $this->createModuleJsonData($fullModulePath, self::CORE);

            $moduleNamespace = $baseModuleNamespace . '\\' . $module;
            $moduleJsonData = $this->persistData($module, $moduleJsonData, $moduleNamespace, self::SUB_MODULE, $parent);

            @file_put_contents($moduleJsonFile, json_encode($moduleJsonData, JSON_UNESCAPED_UNICODE));

            $pathToEntities = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'Entities');
            $this->insertEntitiesData($pathToEntities, $moduleNamespace);
        }
    }

    private function insertModulesData(array $modules, string $modulesPath): void
    {
        $baseModuleNamespace = config('modules.namespace');

        foreach ($modules as $module) {
            if (in_array($module, $this->ignoreDirectories)) {
                continue;
            }

            $fullModulePath = sprintf("%s%s%s", $modulesPath, DIRECTORY_SEPARATOR, $module);

            if (!is_dir($fullModulePath)) {
                continue;
            }

            [$moduleJsonData, $moduleJsonFile] = $this->createModuleJsonData($fullModulePath, self::MODULE);

            $moduleNamespace = $baseModuleNamespace . '\\' . $module;
            $moduleJsonData = $this->persistData($module, $moduleJsonData, $moduleNamespace, self::MODULE);

            @file_put_contents($moduleJsonFile, json_encode($moduleJsonData, JSON_UNESCAPED_UNICODE));

            $pathToEntities = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'Entities');
            $this->insertEntitiesData($pathToEntities, $moduleNamespace);

            $this->insertSubModulesData($fullModulePath, $module);
        }
    }

    private function insertSubModulesData(string $fullModulePath, string $module): void
    {
        $baseNamespace = config('modules.namespace');

        $moduleInnerDirectories = scandir($fullModulePath);

        foreach ($moduleInnerDirectories as $submodule) {
            if (in_array($submodule, $this->ignoreDirectories)) {
                continue;
            }

            $fullSubmodulePath = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, $submodule);
            [$moduleJsonData, $moduleJsonFile] = $this->createModuleJsonData($fullSubmodulePath, self::SUB_MODULE);

            $namespace = $baseNamespace . '\\' . $module . '\\' . $submodule;
            $moduleJsonData = $this->persistData($submodule, $moduleJsonData, $namespace, self::SUB_MODULE);
            $this->updateParentId($moduleJsonData, $module);
            @file_put_contents($moduleJsonFile, json_encode($moduleJsonData, JSON_UNESCAPED_UNICODE));

            $pathToEntities = sprintf("%s%s%s", $fullSubmodulePath, DIRECTORY_SEPARATOR, 'Entities');
            $this->insertEntitiesData($pathToEntities, $namespace);
        }
    }

    private function insertEntitiesData(string $pathToEntities, $subModuleNamespace)
    {
        if (!is_dir($pathToEntities)) {
            return;
        }

        $entities = scandir($pathToEntities);
        if (in_array('.', $entities) and in_array('..', $entities)) {
            //Removing . and .
            unset($entities[0], $entities[1]);
        }

        foreach ($entities as $entity) {
            $entityFullPath = ($pathToEntities . DIRECTORY_SEPARATOR . $entity);
            if (is_dir($entityFullPath)) {

                $entitiesInDirectory = scandir($entityFullPath);
                if (in_array('.', $entitiesInDirectory) and in_array('..', $entitiesInDirectory)) {
                    //Removing . and .
                    unset($entitiesInDirectory[0], $entitiesInDirectory[1]);
                }

                foreach ($entitiesInDirectory as $item) {
                    $this->handleEntities(($entityFullPath . DIRECTORY_SEPARATOR . $item), ($subModuleNamespace . '\\' . $entity), $item);
                }

            } else {
                $this->handleEntities($entityFullPath, $subModuleNamespace, $entity);
            }

        }
    }

    protected function handleEntities($entityFullPath, $subModuleNamespace, $entity)
    {
        if (!file_exists($entityFullPath)) {
            return;
        }

        $entityContent = file_get_contents($entityFullPath);
        if (!str_contains($entityContent, 'extends Model')) {
            return;
        }

        [$moduleJsonData, $moduleJsonFile] = $this->createModuleJsonData($entityFullPath, self::ENTITY);
        $entity = str_replace('.php', '', $entity);

        $namespace = $subModuleNamespace . '\Entities\\' . $entity;
        $moduleJsonData = $this->persistData($entity, $moduleJsonData, $namespace, self::ENTITY);

        $moduleDotJsonPath = (substr($entityFullPath, 0, strpos($entityFullPath, 'Entities'))) . 'module.json';

        if (!file_exists($moduleDotJsonPath)) {
            return;
        }

        $moduleDotJson = json_decode(file_get_contents($moduleDotJsonPath), true);

        unset($moduleJsonData['type'], $moduleJsonData['namespace'], $moduleJsonData['alias'], $moduleJsonData['slug'], $moduleJsonData['name']);
        $moduleJsonData['alternative_names'] = [];
        $moduleJsonData['description'] = "";

        if (!isset($moduleDotJson['entities'])) {
            $moduleDotJson['entities'] = [ucfirst($moduleJsonData['name_en']) => $moduleJsonData];
        } else {
            $moduleDotJson['entities'] += [ucfirst($moduleJsonData['name_en']) => $moduleJsonData];
        }


        @file_put_contents($moduleDotJsonPath, json_encode($moduleDotJson, JSON_UNESCAPED_UNICODE));
    }

    protected function persistData($file, $moduleData, string $namespace, string $type, Platform $parent = null): array
    {
        $moduleData['type'] = $type;
        $moduleData['name'] = $file;
        $moduleData['alias'] = strtolower($file);
        $moduleData['slug'] = $moduleData['alias'];
        $moduleData['name_en'] = $moduleData['name'];
        $moduleData['name_fa'] = $moduleData['name_fa'] ?? '';
        $moduleData['namespace'] = $namespace;
        $moduleData['icon_class'] = $moduleData['icon_class'] ?? '';
        $moduleData['route_name'] = $moduleData['route_name'] ?? '';
        $moduleData['is_active'] = $moduleData['is_active'] ?? 1;

        return $moduleData;
    }

    protected function createModuleJsonData(string $fullModulePath, string $type): array
    {
        $moduleJsonFile = sprintf("%s%s%s", $fullModulePath, DIRECTORY_SEPARATOR, 'module.json');

        $moduleJsonData = [];
        if (file_exists($moduleJsonFile)) {
            $moduleJsonData = json_decode(file_get_contents($moduleJsonFile, 'module.json'), true);
        }

        return [$moduleJsonData, $moduleJsonFile];
    }

    protected function updateParentId($subModule, $module): void
    {
        $moduleEntity = Platform::where('slug', strtolower($module))->first();
        if ($moduleEntity) {
            $subModuleEntity = Platform::where('slug', $subModule['alias'])->first();

            if ($subModuleEntity) {
                $subModuleEntity->update([
                    'parent_id' => $moduleEntity->id,
                ]);
            }
        }
    }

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

    public function cleanUp(): void
    {
        $platforms = Platform::all();

        foreach ($platforms as $platform) {
            if (!$this->isPlatformFileOrDirectoryExists($platform)) {
                $platform->delete();
            }
        }
    }

    private function isPlatformFileOrDirectoryExists(Platform $platform): bool
    {
        $path = str_replace('\\', DIRECTORY_SEPARATOR, $platform->namespace);
        $path = preg_replace('/^App/', 'app', $path);
        $fullPath = base_path(ltrim($path, DIRECTORY_SEPARATOR));

        return match ($platform->type) {
            PlatformType::Module, PlatformType::SubModule => is_dir($fullPath),
            PlatformType::Entity => file_exists($fullPath . '.php'),
        };
    }
}

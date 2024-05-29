<?php

namespace App\Core\General\Commands\Module;

use App\Core\Platform\Entities\Platform;
use Illuminate\Database\Eloquent\Model;

class PersistModulesToTheTableCommand extends GenerateMetaDataCommand
{
    protected $name = 'module:persist-to-table';

    protected $description = 'Persists all modules to core_platform table';

    private array $e = [];

    protected function handleEntities($entityFullPath, $subModuleNamespace, $entity)
    {
        if (!file_exists($entityFullPath)) {
            return;
        }

        $entity = str_replace('.php', '', $entity);
        $namespace = $subModuleNamespace . '\Entities\\' . $entity;
        try {
            if (! (new $namespace()) instanceof Model) {
                return;
            }
        } catch (\Throwable $exception){
            return;
        }

        [$moduleJsonData, $moduleJsonFile] = $this->createModuleJsonData($entityFullPath, self::ENTITY);

        $moduleName = explode('\\', $namespace)[array_search('Entities', explode('\\', $namespace)) - 1];
        $this->updateEntityParentId($entity, $moduleName);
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

        foreach ($moduleDotJson['entities'] as $entity) {
            $p = Platform::updateOrCreate(['slug' => strtolower($entity['name_en']), 'type' => self::ENTITY], [
                'type' => self::ENTITY,
                'name_en' => $entity['name_en'],
                'name_fa' => $entity['name_fa'],
                'icon_class' => $entity['icon_class'],
                'route_name' => $entity['route_name'],
                'description' => $entity['description'] ?? '',
                'namespace' => $namespace,
                'is_active' => $entity['is_active'],
                'alternative_names' => $entity['alternative_names'],
            ]);


            $string = $namespace;
            $newWord = $entity['name_en'];

            $lastBackslashPos = strrpos($string, '\\');
            $lastWord = substr($string, $lastBackslashPos + 1);
            $newString = str_replace($lastWord, $newWord, $string);

            $p->update([
                'namespace' => $newString,
            ]);
        }
    }

    protected function updateEntityParentId($entityName, $moduleName)
    {
        $module = Platform::where('slug', strtolower($moduleName))
            ->whereIn('type', ['module', 'sub_module'])
            ->first();

        if ($module) {
            $entity = Platform::where('type', 'entity')->where('slug', strtolower($entityName))->first();
            if ($entity) {
                $entity->update([
                    'parent_id' => $module->id,
                ]);
            }
        }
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

        Platform::firstOrCreate(['slug' => $moduleData['slug'], 'type' => $moduleData['type']], [
            'type' => $moduleData['type'],
            'name_en' => $moduleData['name_en'],
            'name_fa' => $moduleData['name_fa'],
            'namespace' => $moduleData['namespace'],
            'icon_class' => $moduleData['icon_class'],
            'route_name' => $moduleData['route_name'],
            'description' => $moduleData['description'] ?? '',
            'is_active' => $moduleData['is_active'],
            'parent_id' => !is_null($parent) ? $parent->id : null,
        ]);

        return $moduleData;
    }
}

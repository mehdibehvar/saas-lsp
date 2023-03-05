<?php

namespace App\Core\General\Commands\Module;

use App\Core\Platform\Entities\Platform;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputArgument;

class PersistModulesToTheTableCommand extends GenerateMetaDataCommand
{
    protected $name = 'module:persist-to-table';

    protected $description = 'Persists all modules to core_platform table';

    protected function persistData($file, $moduleData, string $namespace, string $type): array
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

        Platform::updateOrCreate(['slug' => $moduleData['slug'], 'type' => $moduleData['type']], [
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

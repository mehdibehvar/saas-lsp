<?php

namespace App\Core\General\Commands\Module;

use Nwidart\Modules\Support\Config\GenerateConfigReader;
use Nwidart\Modules\Support\Config\GeneratorPath;

class GenerateConfigReaderAdapter extends GenerateConfigReader
{
    public static function read(string $value, string $submoduleName = null): GeneratorPathAdapter
    {
        return new GeneratorPathAdapter(config("modules.paths.sub-module-generator.$value"));
    }
}

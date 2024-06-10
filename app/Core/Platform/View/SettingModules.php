<?php

namespace App\Core\Platform\View;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Contracts\ModuleSettings;
use Illuminate\View\Component;

class SettingModules extends Component
{
    public function __construct(public string $type, public string $module)
    {
    }
    private static array $moduleSettings = [];

    public static function addModule(string $name, string $class)
    {
        if (!is_subclass_of($class, ModuleSettings::class)) {
            throw new \InvalidArgumentException("{$class} param is invalid!");
        }

        self::$moduleSettings = array_merge(self::$moduleSettings, [$name => $class]);
    }

    public function render()
    {
        if (!isset(self::$moduleSettings[$this->module])) {
            return '';
        }
        $moduleSetting = resolve(self::$moduleSettings[$this->module]);
        if (!$moduleSetting instanceof ModuleSettings) {
            return '';
        }

        if ($this->type === 'tab') {
            return WebResponse::viewRender(
                'modules.core.platform.setting.partials._setting-tab',
                ['tabs' => $moduleSetting->tabs()]
            );
        }

        return $moduleSetting->content();
    }
}

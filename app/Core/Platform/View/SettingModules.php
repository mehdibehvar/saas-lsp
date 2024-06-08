<?php

namespace App\Core\Platform\View;

use App\Core\BPMS\View\BPMSSettingModule;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Contracts\ModuleSettings;
use App\Modules\Support\View\SupportSettingModule;
use Illuminate\View\Component;

class SettingModules extends Component
{
    public function __construct(public string $type, public string $module)
    {
    }
    private array $moduleSettings = [
        'support' => SupportSettingModule::class,
        'bpms'    => BpmsSettingModule::class,
    ];

    public function render()
    {
        if (!isset($this->moduleSettings[$this->module])) {
            return '';
        }
        $moduleSetting = resolve($this->moduleSettings[$this->module]);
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

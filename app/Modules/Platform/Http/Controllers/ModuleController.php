<?php

namespace Modules\Platform\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Platform\Entities\Module;

class ModuleController extends Controller
{
    public function manage()
    {
        $modules = Module::all();
        return WebResponse::appView('module.platform.module.manage', compact('modules'));
    }

    public function edit(Module $module)
    {
        dd($module->toArray());
    }
}

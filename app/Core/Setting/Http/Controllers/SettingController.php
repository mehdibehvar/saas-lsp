<?php

namespace Core\Setting\Http\Controllers;

use Core\Setting\Entities\Setting;
use \Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(Request $request)
    {
        if (!$request->has('module')) return;

        dd(Setting::where('module', $request->get('module'))->get());
    }
}

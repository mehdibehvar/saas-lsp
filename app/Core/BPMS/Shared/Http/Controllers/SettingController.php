<?php

namespace App\Core\BPMS\Shared\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        return WebResponse::view('modules.bpms.setting');
    }
}

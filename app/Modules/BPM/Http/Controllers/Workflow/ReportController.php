<?php

namespace Modules\BPM\Http\Controllers\Workflow;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ReportController extends Controller
{
    public function index()
    {
        return app_view('module.bpm.reports');
    }
}

<?php

namespace Modules\BPM\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Validators\Workflow\CreateReportValidator;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return WebResponse::appView('module.bpm.reports');
    }

    public function save(Request $request)
    {
        $createReportValidator = CreateReportValidator::validateOrFail($request->all());
    }
}

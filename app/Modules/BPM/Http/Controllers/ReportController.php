<?php

namespace Modules\BPM\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Services\ReportGenerator\Charts\Bar;
use Modules\BPM\Services\ReportGenerator\Charts\Pie;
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

    public function getReport(Request $request, Workflow $workflow)
    {
        $reports = $workflow->reports;

        $charts = [];

        $baseReportClassNamespace = 'Modules\BPM\Services\ReportGenerator\Charts\\';
        foreach ($reports as $report) {
            $chartClass = $baseReportClassNamespace . ucfirst($report['type']);
            $charts += $chartClass::reportData($report)->build();
        }


        return app_view('module.dashboard.administrator', compact('charts'));
    }
}

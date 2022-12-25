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
        $report = $workflow->reports;

        $pieChart = Pie::reportData($report[0])->build();
        $barChart = Bar::reportData($report[0])->build();

        return app_view('module.dashboard.administrator', compact('pieChart', 'barChart'));
    }
}

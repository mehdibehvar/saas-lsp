<?php

namespace App\Modules\BPM\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\BPM\Entities\Workflow\Workflow;
use App\Modules\BPM\Validators\Workflow\CreateReportValidator;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return WebResponse::appView('module.bpm.reports');
    }

    public function save(Request $request, Workflow $workflow)
    {
        $createReportValidator = CreateReportValidator::validateOrFail($request->all());

        $reportData = $createReportValidator->except(['_token']);

        $workflow->addReport($reportData)->save();

        return JsonResponse::success('گزارش اضافه شد');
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

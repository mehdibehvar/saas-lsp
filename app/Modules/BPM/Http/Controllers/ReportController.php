<?php

namespace Modules\BPM\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BPM\Entities\Workflow\Workflow;
use Modules\BPM\Processors\ReportGenerator;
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

        /** @var ReportGenerator $report*/
        $report = $workflow->reports;

        dd($report[0]->generate());
    }
}

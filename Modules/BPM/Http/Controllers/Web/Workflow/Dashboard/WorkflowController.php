<?php

namespace Modules\BPM\Http\Controllers\Web\Workflow\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Services\User\UserService;

class WorkflowController extends Controller
{
    private const PER_PAGE = 15;

    public function __construct(private UserService $userService)
    {
//        $this->userService->canWithForbiddenPage(['use_crm', 'manage_orders', 'manage_events', 'teacher', 'mentor']);
    }

    public function createVars(Request $request)
    {

    }

    public function getVars(Request $request)
    {

    }


}

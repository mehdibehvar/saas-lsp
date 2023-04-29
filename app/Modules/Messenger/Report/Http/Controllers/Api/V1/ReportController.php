<?php

namespace App\Modules\Messenger\Report\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Messenger\Message\Entities\Message;
use App\Modules\Messenger\Report\Requests\Api\V1\ReportRequest;

class ReportController extends Controller
{
    public function store(Message $message, ReportRequest $request)
    {
        $user = auth()->user();

        $type = $request->get('type');

        $user->reportTo($message, $type);
        $message->touch();

        return [
            'success' => true,
        ];
    }
}

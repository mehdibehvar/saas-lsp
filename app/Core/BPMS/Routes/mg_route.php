<?php

use App\Core\Notify\Http\Controllers\API\V3\Admin\ReceivedSmsController;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;

Route::prefix('core/bpms/workflow/task/received-sms')
    ->middleware(['auth'])
    ->name('bpms.workflow.task.received-sms.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
            'GET',
            'list',
            ReceivedSmsController::class,
            'index',
            'modules.bpms.followup-modal.received-sms._index',
            function () {
                return [
                    'search' => request()->get('search'),
                ];
            }
        )
            ->name('list');
    });

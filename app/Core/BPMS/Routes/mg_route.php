<?php

declare(strict_types=1);

use App\Collections\V3RouteControllerCollection;
use App\Core\Notify\Http\Controllers\API\V3\Admin\ReceivedSmsController;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Http\Controllers\API\V3\Admin\TermController;
use App\DTOs\V3RouteControllerDTO;
use App\Utilities\V3RoutesAdaptor;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::prefix('core/bpms/workflow/task/received-sms')
    ->middleware(['auth'])
    ->name('bpms.workflow.task.received-sms.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
                         'GET',
            controllers: new V3RouteControllerCollection(
                             [
                                 new V3RouteControllerDTO(
                                     controller: ReceivedSmsController::class,
                                     controllerMethod: 'index',
                                     v3Params: function (Request $request) {
                                         return [
                                             'search' => $request->get('search'),
                                             'searchJoin' => 'or',
                                             'orderBy' => 'created_at',
                                             'sortedBy' => 'desc',
                                             'per_page' => 30
                                         ];
                                     }
                                 ),
                             ]
                         ),
            url: 'list',
            viewPath: 'modules.bpms.followup-modal.received-sms._index',
        )
            ->name('list');
    });

Route::prefix('core/bpms/workflow/task/user-tags')
    ->middleware(['auth'])
    ->name('bpms.workflow.task.user-tags.')
    ->group(static function (): void {
        V3RoutesAdaptor::createRoute(
                         'GET',
            controllers: new V3RouteControllerCollection(
                             [
                                 new V3RouteControllerDTO(
                                     controller: TermController::class,
                                     controllerMethod: 'index',
                                     v3Params: function (Request $request) {
                                         return [
                                             'includes' => 'media',
                                             'searchFields' => 'module:in;',
                                             'search' => 'module:' .TermModule::User->value . ';',
                                             'searchJoin' => 'or',
                                             'orderBy' => 'created_at',
                                             'sortedBy' => 'desc',
                                             'per_page' => config('pagination.default_per_page')
                                         ];
                                     }
                                 ),
                             ]
                         ),
            url: 'list',
            viewPath: 'modules.bpms.followup-modal.user-tags._form',
        )
            ->name('list');
    });

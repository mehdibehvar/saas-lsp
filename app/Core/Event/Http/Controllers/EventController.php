<?php

namespace App\Core\Event\Http\Controllers;

use App\Core\Event\Http\Filters\EventFilter;
use App\Core\Event\Listeners\FetchEvents;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;

class EventController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p') ?? config('pagination.default_per_page');
        $events = (new EventFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        return WebResponse::appView(
            'module.core.event.list',
            compact('events')
        );
    }

    public function fetch()
    {
        FetchEvents::dispatch();

        return JsonResponse::success('رویداد ها سیستم بازنویسی شد.');
    }
}

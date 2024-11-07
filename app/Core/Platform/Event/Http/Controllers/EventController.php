<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Platform\Event\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Platform\Event\Http\Filters\EventFilter;
use App\Core\Platform\Event\Listeners\FetchEvents as FetchEventsListener;
use Illuminate\Http\Request;

class EventController
{
    public function list(Request $request)
    {
        $events = (new EventFilter())
            ->search($request->get('s'))
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.core.platform.event.list',
            compact('events')
        );
    }

    public function fetch()
    {
        resolve(FetchEventsListener::class)->handle();

        return JsonResponse::success('رویداد ها سیستم بازنویسی شد.');
    }
}

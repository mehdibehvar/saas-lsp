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

namespace App\Modules\CMS\Http\Controllers;

use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use Illuminate\Routing\Controller;
use Illuminate\View\View;

class SeriesController extends Controller
{
    /**
     * Display a paginated list of content series.
     *
     * This method returns a list of all content series along with
     * their possible types and statuses for display in the list page.
     * The results are paginated based on the configuration setting.
     *
     * @return View Returns a view with series list, types, and statuses
     */
    public function index(): View
    {
        $query = Series::query();

        if (request()->has('s')) {
            $search = request()->get('s');
            $query->where(static function ($q) use ($search): void {
                $q->where('title_fa', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                ;
            });
        }
        $series   = $query->paginate();
        $types    = SeriesType::list();
        $statuses = SeriesStatus::list();

        return view('modules.cms.series.list', compact('series', 'statuses', 'types'));
    }

    public function items(Series $series): View
    {
        $posts = $series->posts()->paginate();

        // dd($posts);
        return view('modules.cms.series.items', compact('series', 'posts'));
    }
}

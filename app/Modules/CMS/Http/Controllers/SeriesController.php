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

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\CMS\Entities\Series;
use App\Modules\CMS\Enums\SeriesStatus;
use App\Modules\CMS\Enums\SeriesType;
use App\Modules\CMS\Http\Requests\Web\CreateSeriesRequest;
use App\Modules\CMS\Http\Requests\Web\UpdateSeriesRequest;
use App\Modules\CMS\Mappers\SeriesMapper;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SeriesController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService,
    ) {
    }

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

        $series   = $query->withPostsCount()->latest()->paginate(config('cms.pagination.series'));
        $types    = SeriesType::list();
        $statuses = SeriesStatus::list();

        return view('modules.cms.series.list', compact('series', 'statuses', 'types'));
    }

    /**
     * Create a new content series.
     *
     * This method processes the creation request for a new series.
     * It validates the input, maps the data using DTO pattern,
     * and stores the new series in the database.
     *
     * @param CreateSeriesRequest $request Contains the new series data
     *
     * @return JsonResponse Returns success message upon successful creation
     */
    public function store(CreateSeriesRequest $request)
    {
        $seriesDTO = SeriesMapper::requestMap($request, Auth::user());
        $series    = new Series();
        $series    = SeriesMapper::entityMap($series, $seriesDTO);
        $series->save();
        // assign media
        $mediaUniqueId = $request->get('media_unique_id') ?? null;
        if ($mediaUniqueId) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $mediaUniqueId,
                entityId: $series->getKey(),
                entityType: $series->getMorphClass(),
            ));
        }

        return JsonResponse::success('سری جدید با موفقیت ذخیره شد');
    }

    /**
     * Update an existing content series.
     *
     * This method processes the update request for an existing series.
     * It validates the input, maps the updated data using DTO pattern,
     * and saves the changes to the database.
     *
     * @param UpdateSeriesRequest $request Contains the updated series data
     * @param Series              $series  The series model to be updated
     *
     * @return JsonResponse Returns success message upon successful update
     */
    public function update(UpdateSeriesRequest $request, Series $series)
    {
        $seriesDTO = SeriesMapper::requestMap($request, Auth::user());
        $series    = SeriesMapper::entityMap($series, $seriesDTO);
        $series->save();

        return JsonResponse::success('سری با موفقیت بروزرسانی شد');
    }

    /**
     * Soft delete a content series.
     *
     * This method performs a soft delete on the specified series.
     * The record remains in the database but is marked as deleted
     * using the deleted_at timestamp. This allows for potential
     * recovery and maintains referential integrity.
     *
     * @param Series $series The series model to be deleted
     *
     * @return JsonResponse Returns success message upon successful deletion
     */
    public function destroy(Series $series)
    {
        $series->delete();

        return JsonResponse::success('سری با موفقیت حذف شد');
    }
}

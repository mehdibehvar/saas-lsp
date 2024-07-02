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

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\RemoteFile;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Enums\HookDownloadType;
use App\Modules\CMS\Excel\HookDownloadExcel;
use App\Modules\CMS\Http\Filters\HookFilter;
use App\Modules\CMS\Http\Requests\Web\ExportLogRequest;
use App\Modules\CMS\Http\Resources\Web\HookAddOrEditResourceTransformer;
use App\Modules\CMS\Http\Resources\Web\HookListResourceTransformerCollection;
use App\Modules\CMS\Services\HookFileCacheManager;
use App\Modules\CMS\Services\HookFileHashMakerService;
use App\Modules\CMS\Services\HookService;
use App\Modules\CMS\Services\HookSparkChartGeneratorService;
use App\Modules\CMS\Validators\CreateHookValidator;
use App\Modules\CMS\Validators\UpdateHookValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class HookController extends Controller
{
    public function __construct(
        private TermRepository $termRepository
    ) {
    }

    public function list(Request $request)
    {
        $hooks = (new HookFilter())
            ->with(['shortLinks', 'downloadShortUrl', 'landingShortUrl', 'media'])
            ->withCount(['downloads'])
            ->search($request->get('s'))
            ->with('terms')
            ->latest()
            ->paginate()
        ;

        foreach ($hooks->items() as $hook) {
            $hook->file_downloads_sum = (int) $hook->downloads()->sum('count');
            $hook->lead_count         = (int) $hook->downloads()->count();
            $hook->today_lead_count   = (int) $hook->downloads()->whereBetween('updated_at', [
                Carbon::today()->startOfDay(),
                Carbon::today()->endOfDay(),
            ])->count();
            $hook->new_users_count       = (int) $hook->downloads()->where('new_user', 1)->count();
            $hook->today_new_users_count = (int) $hook->downloads()->where('new_user', 1)
                ->whereBetween('created_at', [
                    Carbon::today()->startOfDay(),
                    Carbon::today()->endOfDay(),
                ])->count()
            ;
            $hook->today_downloads_count = (int) $hook->downloads()
                ->whereBetween('updated_at', [
                    Carbon::today()->startOfDay(),
                    Carbon::today()->endOfDay(),
                ])->sum('count')
            ;
            $hook->leads_chart     = (new HookSparkChartGeneratorService($hook))->generate();
            $hook->latest_download = $hook->downloads()->orderBy('updated_at', 'desc')->first();
            //            $hook->file = $hook->getFirstMediaUrl(MediaCollectionEnum::DOCUMENTS->value);
            $hook->banner = $hook->getFirstMediaUrl(MediaCollectionEnum::BANNER->value, MediaConversionEnum::SMALL_THUMBNAIL->value);
        }

        $hooks = HookListResourceTransformerCollection::collection($request, $hooks);

        return WebResponse::view('modules.cms.hooks.list', compact('hooks'));
    }

    public function addOrEdit(Request $request, Hook $hook)
    {
        $hook->load(['downloadShortUrl', 'landingShortUrl', 'media']);
        $personas   = Persona::query()->select(['id', 'name', 'image', 'description'])->latest()->get();
        $terms      = Term::query()->select(['id', 'name_fa', 'type'])->latest()->get();
        $categories = $terms->where('type', TermType::Category->value);
        $tags       = $terms->where('type', TermType::Tag->value);

        $transformer = (new HookAddOrEditResourceTransformer($request, $hook))
            ->setPersonas($personas)
            ->setTags($tags)
            ->setCategories($categories)
            ->transform()
        ;

        if ($request->is('*/edit')) {
            return WebResponse::view('modules.cms.hooks.edit', compact('transformer'));
        }

        return WebResponse::view('modules.cms.hooks.add', compact('transformer'));
    }

    public function download(Request $request, Hook $hook)
    {
        if (!$request->has('h')) {
            abort(403, 'شما به این فایل دسترسی ندارید');
        }
        $hash        = $request->get('h');
        $decodedHash = (new HookFileHashMakerService())->decode($hash);
        if (empty($decodedHash)) {
            abort(403, 'شما به این فایل دسترسی ندارید');
        }

        $fileMedia = $hook->getFirstMedia(MediaCollectionEnum::DOCUMENT->value);
        if (!$fileMedia || !RemoteFile::exists($fileMedia->getFullUrl())) {
            abort(404, 'فایل مورد نظر وجود ندارد');
        }

        $downloadType        = $hook['fields']['conditions']['hook_download_type'] ?? '';
        $hookDownload        = HookDownload::query()->findOrFail($decodedHash[0]);
        $hookDownload->count = ++$hookDownload->count;
        $hookDownload->save();
        $fileName = $fileMedia->original_name ?? $fileMedia->file_name;

        if ($downloadType === HookDownloadType::Displayable->value) {
            return response()->redirectTo($fileMedia->getFullUrl());
        }

        try {
            $hookCacheFileService = new HookFileCacheManager($hook);
            if (!$hookCacheFileService->cacheDownloadFileExists()) {
                $hookCacheFileService->create();
            }

            return response()->streamDownload(static function () use ($hookCacheFileService): void {
                echo file_get_contents($hookCacheFileService->fullPath());
            }, $fileName, [
                'Content-Type'        => pathinfo($hookCacheFileService->fullPath())['extension'],
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]);
        } catch (\Exception $exception) {
            Log::error('HookController:download', [$exception->getMessage()]);
            abort(500);
        }
        //        $hookCacheFileService->create();
        //
        //        return response()->streamDownload(static function () use ($hook): void {
        //            echo file_get_contents(storage_url($hook->file));
        //        }, $fileName, [
        //            'Content-Type' => pathinfo(storage_url($hook->file))['extension'],
        //            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        //        ]);
    }

    public function create(Request $request)
    {
        $validator = CreateHookValidator::validateOrFail($request->all());
        if ($validator->hasCustomError()) {
            return JsonResponse::badRequest($validator->errorsForApi()[0]);
        }

        try {
            $hookDto     = HookDTO::fromRequest($request);
            $hookService = new HookService($hookDto, $this->termRepository);
            $hook        = $hookService->save();
        } catch (BusinessException $businessException) {
            return JsonResponse::badRequest($businessException->getMessage());
        }

        return JsonResponse::json('قلاب با موفقیت ایجاد شد', Response::HTTP_ACCEPTED, [
            'backUrl' => route('cms.hook.edit', $hook->id),
        ]);
    }

    public function update(Request $request, Hook $hook)
    {
        $validator = UpdateHookValidator::validateOrFail($request->all());
        if ($validator->hasCustomError()) {
            return JsonResponse::badRequest($validator->errorsForApi()[0]);
        }

        try {
            $hookDto = HookDTO::fromRequest($request);
            $hookDto->setHookId($hook->id);
            $hookService = new HookService($hookDto, $this->termRepository);
            $hookService->save();
        } catch (BusinessException $businessException) {
            return JsonResponse::badRequest($businessException->getMessage());
        }

        return JsonResponse::json('قلاب با موفقیت بروز شد!', Response::HTTP_ACCEPTED);
    }

    public function delete(Request $request, Hook $hook)
    {
        $hook->delete();

        return JsonResponse::json('قلاب با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
    }

    public function exportLog(ExportLogRequest $request, Hook $hook)
    {
        $fileExtension    = strtolower($request->get('extension', config('cms.default-hook-export-extensions')));
        $allowedExtension = config('cms.allowed-hook-export-extensions');
        if (!\in_array($fileExtension, $allowedExtension, true)) {
            throw ValidationException::withMessages([
                'extension' => ['پسوند فایل انتخاب شده اشتباه است'],
            ]);
        }

        if (0 === $hook->downloads()->count()) {
            throw ValidationException::withMessages([
                'extension' => ['لاگی وجود ندارد'],
            ]);
        }

        $columns = $request->has('columns')
            ? explode(',', $request->get('columns'))
            : [];
        $excel = new HookDownloadExcel($hook);
        if ($columns) {
            $excel->setColumns($columns);
        }

        return Excel::download(
            $excel,
            sprintf('%s.%s', $hook->slug, $fileExtension),
            ucfirst($fileExtension),
        );
    }
}

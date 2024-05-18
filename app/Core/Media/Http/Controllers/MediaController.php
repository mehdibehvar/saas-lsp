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

namespace App\Core\Media\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\UpdateMediaDTO;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Filters\MediaLibraryFilter;
use App\Core\Media\Http\Requests\Web\UpdateMediaRequest;
use App\Core\Media\Services\Contracts\MediaService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct(
        private readonly MediaService $mediaService
    ) {
    }

    public function index(Request $request)
    {
        $collectionName = $request->get('collection_name')
            ? MediaCollectionEnum::from($request->get('collection_name'))
            : null;
        $medias         = (new MediaLibraryFilter())
            ->search($request->get('s'))
            ->collectionName($collectionName)
            ->latest()
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view('modules.core.files.list', compact('medias'));
    }

    public function edit(string $uuid)
    {
        $mediaRecord = MediaLibrary::query()->where('uuid', $uuid)->firstOrFail();

        $this->authorize('update', $mediaRecord);

        $media = $this->mediaService->show($uuid);

        return WebResponse::view('modules.core.files.edit', compact('media'));
    }

    public function update(UpdateMediaRequest $request, string $uuid)
    {
        $mediaRecord = MediaLibrary::query()->where('uuid', $uuid)->firstOrFail();

        $this->authorize('update', $mediaRecord);

        $this->mediaService->update(new UpdateMediaDTO(
            uuid: $uuid,
            title: $request->get('title'),
            status: $request->get('status'),
        ));

        return JsonResponse::success('فایل با موفقیت به روزرسانی شد.');
    }

    public function delete(string $uuid)
    {
        $mediaRecord = MediaLibrary::query()->where('uuid', $uuid)->firstOrFail();

        $this->authorize('delete', $mediaRecord);

        $this->mediaService->delete($uuid);

        return JsonResponse::success('فایل مورد نظر با موفقیت حذف شد.');
    }
}

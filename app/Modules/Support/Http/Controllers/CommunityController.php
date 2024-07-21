<?php

declare(strict_types=1);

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

namespace App\Modules\Support\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Support\Entities\Community;
use App\Modules\Support\Http\Filters\CommunitiesFilter;
use App\Modules\Support\Validators\CommunityValidator;
use Illuminate\Http\Request;

class CommunityController
{
    public function __construct(
        private MediaService $mediaService
    ) {
    }

    public function list(Request $request)
    {
        $selectCommunities = Community::getForSelect(false);
        $communities = (new CommunitiesFilter())
            ->withCount('topics')
            ->with(['children', 'media'])
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->get();

        $communities->map(static function ($community) {
            $community->icon_image = $community
                ->getFirstMediaUrl(
                    MediaCollectionEnum::IMAGES->value,
                    MediaConversionEnum::SMALL_THUMBNAIL->value
                );

            return $community;
        });

        return WebResponse::view(
            'modules.support.community.list',
            compact('communities', 'selectCommunities')
        );
    }

    public function add()
    {
        return WebResponse::view('modules.support.community.form');
    }

    public function createOrUpdate(Request $request, Community $community)
    {
        $validator = CommunityValidator::validateOrFail($request->all());
        $data = $validator->only([
                                     'slug', 'name_en', 'name_fa', 'icon_image',
                                     'icon_code', 'description', 'is_active',
                                     'parent',
                                 ]);

        $community->slug = $data['slug'];
        $community->name_en = $data['name_en'];
        $community->name_fa = $data['name_fa'];
        $community->icon_code = $data['icon_code'];
        $community->description = $data['description'];
        $community->is_active = isset($data['is_active']);
        $community->parent_id = is_numeric($data['parent']) ? $data['parent'] : null;
        $community->save();

        if ($validator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId  : $validator->get('unique_id'),
                entityId  : $community->id,
                entityType: $community->getMorphClass(),
            ));
        }
        //        $fileData = isset($data['icon_image']) ? json_decode($data['icon_image'], true) : null;
        //        $image = Attachment::createOrUpdate($fileData, $data['name_fa']);
        //        if ($image) {
        //            $community->icon_image = $image->url ?? null;
        //            $community->save();
        //            $community->attachments()->sync($image);
        //        }

        return JsonResponse::success('جامعه با موفقیت ذخیره شد.');
    }

    public function delete(Community $community)
    {
        $community->delete();

        return JsonResponse::success("جامعه {$community->title} حذف شد.");
    }
}

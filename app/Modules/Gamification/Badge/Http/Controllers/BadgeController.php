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

namespace App\Modules\Gamification\Badge\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Badge\Http\Filters\BadgeFilter;
use App\Modules\Gamification\Badge\Validators\BadgeValidator;
use App\Modules\Gamification\Unit\Entities\Unit;
use Illuminate\Http\Request;

class BadgeController
{
    public function __construct(
        private readonly MediaService $mediaService
    )
    {
    }

    public function list(Request $request)
    {
        $badges = (new BadgeFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view('modules.gamification.badge.list', compact('badges'));
    }

    public function add()
    {
        $unites = $this->getUnites();

        return WebResponse::view(
            'modules.gamification.badge.form',
            compact('unites')
        );
    }

    public function edit(Badge $badge)
    {
        $unites = $this->getUnites();

        return WebResponse::view(
            'modules.gamification.badge.form',
            compact('badge', 'unites')
        );
    }

    public function createOrUpdate(Request $request, Badge $badge)
    {
        $validator = BadgeValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'name_fa', 'name_en', 'badge_group',
            'order_in_group', 'is_active', 'unique_id',
            'payload', 'assignment_conditions',
        ]);

        $badge->name_en               = $data['name_en'];
        $badge->name_fa               = $data['name_fa'];
        $badge->badge_group           = $data['badge_group'];
        $badge->order_in_group        = $data['order_in_group'];
        $badge->is_active             = isset($data['is_active']);
        $badge->payload               = $data['payload']               ?? null;
        $badge->assignment_conditions = $data['assignment_conditions'] ?? null;

//        $badge->icon_url = '';
//        if (isset($data['icon_url'])) {
//            $fileData        = json_decode($data['icon_url'], true);
//            $attachment      = Attachment::createOrUpdate($fileData, $data['name_en']);
//            $badge->icon_url = storage_url($attachment->url);
//        }

        $badge->save();
        if (isset($data['unique_id']) && $data['unique_id']) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                $data['unique_id'],
                $badge->id,
                $badge->getMorphClass()
            ));
        }
//        isset($attachment) && $badge->attachments()->save($attachment);

        return JsonResponse::success(
            'نشان با موفقیت ذخیره شد',
            ['backUrl' => route('gamification.badge.edit', $badge->id)]
        );
    }

    public function delete(Badge $badge)
    {
        $badge->delete();

        return JsonResponse::success(
            'نشان مورد نظر با موفقیت حذف شد.',
            ['backUrl' => route('gamification.badge.list')]
        );
    }

    private function getUnites(): array
    {
        return Unit::query()
            ->with('media')
            ->select(['id', 'name_fa', 'name_fa'])->get()->toArray()
        ;
    }
}

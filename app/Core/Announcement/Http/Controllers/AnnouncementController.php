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

namespace App\Core\Announcement\Http\Controllers;

use App\Core\Announcement\Entities\Announcement;
use App\Core\Announcement\Http\Filters\AnnouncementFilter;
use App\Core\Announcement\Validators\AnnouncementValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AnnouncementController extends Controller
{
    public function list(Request $request)
    {
        $announcements = (new AnnouncementFilter())
            ->search($request->get('s'))
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.core.announcement.list',
            compact('announcements')
        );
    }

    public function add()
    {
        return WebResponse::view('modules.core.announcement.form');
    }

    public function edit(Announcement $announcement)
    {
        $justForUsers = $announcement->just_for_users ? User::query()
            ->whereIn('id', $announcement->just_for_users)
            ->get(['id', 'display_name']) : [];

        $justForPositions = $announcement->just_for_positions ? Position::query()
            ->whereIn('name_en', $announcement->just_for_positions)
            ->get(['name_fa', 'name_en']) : [];

        return WebResponse::view(
            'modules.core.announcement.form',
            compact('announcement', 'justForUsers', 'justForPositions')
        );
    }

    public function createOrUpdate(Announcement $announcement, Request $request)
    {
        $validator = AnnouncementValidator::validateOrFail($request->all());
        $data      = $validator->only([
            'just_for_positions', 'payload', 'starts_at', 'expires_at',
            'title', 'content', 'just_for_users',
        ]);

        $announcement->title              = $data['title'];
        $announcement->content            = $data['content'];
        $announcement->payload            = $data['payload']                       ?? null;
        $announcement->just_for_positions = $data['just_for_positions'] ?? null;
        $announcement->just_for_users     = $data['just_for_users']         ?? null;
        $announcement->starts_at          = $data['starts_at']                   ?? null;
        $announcement->expires_at         = $data['expires_at']                 ?? null;
        $announcement->save();

        return JsonResponse::success('اعلامیه با موفقیت ذخیره شد.');
    }

    public function delete(Announcement $announcement)
    {
        $announcement->delete();

        return JsonResponse::success('اعلامیه مورد نظر با موفقیت حذف شد.');
    }
}

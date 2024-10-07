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

namespace App\Core\User\Mappers;

use App\Core\User\DTOs\ResumeDTO;
use App\Core\User\Entities\Resume;
use App\Core\User\Entities\User;
use App\Core\User\Enums\ResumeStatus;
use App\Core\User\Enums\ResumeType;
use App\Modules\HR\Shared\Enums\Positions;
use Illuminate\Http\Request;

class ResumeMapper
{
    public static function mapRequest(Request $request, User $user): ResumeDTO
    {
        $status = $request->get('status');

        $data                   = new ResumeDTO($user, self::getUserResumeType($user));
        $data->status           = null !== $status ? ResumeStatus::from($status) : null;
//        $data->bannerUrl        = $request->get('banner_url')        ?? null;
        $data->fullName         = $request->get('full_name')         ?? null;
        $data->position         = $request->get('position')          ?? null;
        $data->description      = $request->get('description')       ?? null;
        $data->shortDescription = $request->get('short_description') ?? null;
        $data->whatsapp         = $request->get('whatsapp')          ?? null;
        $data->telegram         = $request->get('telegram')          ?? null;
        $data->github           = $request->get('github')            ?? null;
        $data->dribble          = $request->get('dribble')           ?? null;
        $data->gitlab           = $request->get('gitlab')            ?? null;
        $data->linkedin         = $request->get('linkedin')          ?? null;
        $data->x                = $request->get('x')                 ?? null;
        $data->instagram        = $request->get('instagram')         ?? null;
        $data->website          = $request->get('website')           ?? null;
        $data->mobile           = $request->get('mobile')            ?? null;
        $data->landlineNumber   = $request->get('landline_number')   ?? null;
        $data->email            = $request->get('email')             ?? null;
        $data->address          = $request->get('address')           ?? null;
//        $data->avatarUrl        = $request->get('avatar_url')        ?? null;
        $data->uniqueId         = $request->get('unique_id')         ?? null;

        return $data;
    }

    public static function entityMap(Resume $resume, ResumeDTO $data): Resume
    {
        $resume->user_id           = $data->user->id;
        $resume->type              = $data->type;
        $resume->status            = $data->status;
//        $resume->banner_url        = $data->bannerUrl;
        $resume->full_name         = $data->fullName;
        $resume->position          = $data->position;
        $resume->description       = $data->description;
        $resume->short_description = $data->shortDescription;
        $resume->experiences       = $data->experiences;
        $resume->languages         = $data->languages;
        $resume->education         = $data->education;
        $resume->skills            = $data->skills;
        $resume->courses           = $data->courses;
        $resume->certifications    = $data->certifications;
        $resume->portfolio         = $data->portfolio;
        $resume->contact_info      = $data->getContactInfo();
        $resume->social_info       = $data->getSocialInfo();

        return $resume;
    }

    private static function getUserResumeType(User $user): ResumeType
    {
        $employee          = $user->employee;
        $positionId        = $employee?->position_id;
        $otherPositionsIds = $employee?->other_positions ?? [];
        $allPositions      = array_merge([$positionId], $otherPositionsIds);

        if (\in_array(Positions::Teacher->value, $allPositions, true)) {
            return ResumeType::Teacher;
        }

        if (\in_array(Positions::LmsSupport->value, $allPositions, true)) {
            return ResumeType::Mentor;
        }

        return ResumeType::User;
    }
}

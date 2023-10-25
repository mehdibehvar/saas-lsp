<?php

namespace App\Core\User\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\Resume;
use App\Core\User\Entities\User;
use App\Core\User\Enums\ResumeType;
use App\Core\User\Validators\SaveResumeValidator;
use App\Modules\HR\Shared\Enums\Positions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeController
{
    public function form(Request $request, User $user)
    {
        $resume = Resume::findByUserId($user->id);

        return WebResponse::view('modules.core.user.resume.form-add-edit', compact('user', 'resume'));
    }

    public function save(Request $request, User $user)
    {
        $resumeValidator = SaveResumeValidator::validateOrFail($request->all());

        $resume = $resumeValidator->asDTO();

        $createdResume = Resume::query()->updateOrCreate([
            'user_id' => $user->id,
        ], [
            'type' => $this->getUserResumeType($user),
            'status' => $resume->getStatus(),
            'banner_url' => $resume->getBannerUrl(),
            'full_name' => $resume->getFullName(),
            'position' => $resume->getPosition(),
            'description' => $resume->getDescription(),
            'experiences' => $resume->getExperiences(),
            'languages' => $resume->getLanguages(),
            'education' => $resume->getEducation(),
            'skills' => $resume->getSkills(),
            'courses' => $resume->getCourses(),
            'certifications' => $resume->getCertifications(),
            'portfolio' => $resume->getPortfolio(),
            'contact_info' => $resume->getContactInfo(),
            'social_info' => $resume->getSocialInfo(),
        ]);

        if ($request->has('avatar_url')) {
            $catalogue = json_decode($resumeValidator->get('avatar_url'), true);
            $attachmentAvatarUrl = Attachment::createOrUpdate($catalogue);
            $avatarFullUrl = Storage::url($attachmentAvatarUrl->url);

            $createdResume->avatar_url = $avatarFullUrl;
            $createdResume->save();
        }

        return JsonResponse::success('ذخیره شد');
    }

    private function getUserResumeType(User $user): ResumeType
    {
        $employee = $user->employee;
        $positionId = $employee?->position_id;
        $otherPositionsIds = $employee?->other_positions ?? [];
        $allPositions = array_merge([$positionId], $otherPositionsIds);

        if (in_array(Positions::Teacher->value, $allPositions)) {
            return ResumeType::Teacher;
        } elseif (in_array(Positions::LmsSupport->value, $allPositions)) {
            return ResumeType::Mentor;
        }else{
            return ResumeType::User;
        }
    }
}

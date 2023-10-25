<?php

namespace App\Core\User\Services;

use App\Core\Attachment\Entities\Attachment;
use App\Core\User\DTOs\ResumeDTO;
use App\Core\User\Entities\Resume;
use App\Core\User\Entities\User;
use App\Core\User\Enums\ResumeType;
use App\Modules\HR\Shared\Enums\Positions;
use Illuminate\Support\Facades\Storage;

class UserResumeService
{
    public function __construct(private User $user, private ResumeDTO $resumeDTO)
    {
    }

    public function save(): Resume
    {
        $createdResume = Resume::query()->updateOrCreate([
            'user_id' => $this->user->id,
        ], [
            'type' => $this->getUserResumeType($this->user),
            'status' => $this->resumeDTO->getStatus(),
            'banner_url' => $this->resumeDTO->getBannerUrl(),
            'full_name' => $this->resumeDTO->getFullName(),
            'position' => $this->resumeDTO->getPosition(),
            'description' => $this->resumeDTO->getDescription(),
            'experiences' => $this->resumeDTO->getExperiences(),
            'languages' => $this->resumeDTO->getLanguages(),
            'education' => $this->resumeDTO->getEducation(),
            'skills' => $this->resumeDTO->getSkills(),
            'courses' => $this->resumeDTO->getCourses(),
            'certifications' => $this->resumeDTO->getCertifications(),
            'portfolio' => $this->resumeDTO->getPortfolio(),
            'contact_info' => $this->resumeDTO->getContactInfo(),
            'social_info' => $this->resumeDTO->getSocialInfo(),
        ]);


        if ($this->resumeDTO->getAvatarUrl()) {
            $catalogue = json_decode($this->resumeDTO->getAvatarUrl(), true);
            $attachmentAvatarUrl = Attachment::createOrUpdate($catalogue);
            $avatarFullUrl = Storage::url($attachmentAvatarUrl->url);

            $createdResume->avatar_url = $avatarFullUrl;
            $createdResume->save();
        }

        return $createdResume;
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
        } else {
            return ResumeType::User;
        }
    }
}

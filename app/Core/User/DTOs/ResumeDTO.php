<?php

namespace App\Core\User\DTOs;

use App\Core\User\Entities\User;
use App\Core\User\Enums\ResumeStatus;
use App\Core\User\Enums\ResumeType;

class ResumeDTO
{
    private ?int $status;
    private ?string $bannerUrl;
    private ?string $fullName;
    private ?string $position;
    private ?string $description;
    private ?string $whatsapp;
    private ?string $telegram;
    private ?string $github;
    private ?string $dribble;
    private ?string $gitlab;
    private ?string $linkedin;
    private ?string $x;
    private ?string $instagram;
    private ?string $website;
    private ?string $mobile;
    private ?string $landlineNumber;
    private ?string $email;
    private ?string $address;

    public function __construct(private array $requestData)
    {
        $this->status = $this->requestData['status'] ?? null;
        $this->bannerUrl = $this->requestData['banner_url'] ?? null;
        $this->fullName = $this->requestData['full_name'] ?? null;
        $this->position = $this->requestData['position'] ?? null;
        $this->description = $this->requestData['description'] ?? null;
        $this->whatsapp = $this->requestData['whatsapp'] ?? null;
        $this->telegram = $this->requestData['telegram'] ?? null;
        $this->github = $this->requestData['github'] ?? null;
        $this->dribble = $this->requestData['dribble'] ?? null;
        $this->gitlab = $this->requestData['gitlab'] ?? null;
        $this->linkedin = $this->requestData['linkedin'] ?? null;
        $this->x = $this->requestData['x'] ?? null;
        $this->instagram = $this->requestData['instagram'] ?? null;
        $this->website = $this->requestData['website'] ?? null;
        $this->mobile = $this->requestData['mobile'] ?? null;
        $this->landlineNumber = $this->requestData['landline_number'] ?? null;
        $this->email = $this->requestData['email'] ?? null;
        $this->address = $this->requestData['address'] ?? null;

//        $this->experiences = $this->requestData[''] ?? null;
//        $this->languages = $this->requestData[''] ?? null;
//        $this->education = $this->requestData[''] ?? null;
//        $this->skills = $this->requestData[''] ?? null;
//        $this->courses = $this->requestData[''] ?? null;
//        $this->certifications = $this->requestData[''] ?? null;
//        $this->portfolio = $this->requestData[''] ?? null;
//        $this->contactInfo = $this->requestData[''] ?? null;
//        $this->socialInfo = $this->requestData[''] ?? null;
    }

    public function getType(User $user)
    {
        $employee = $user->employee;

        return match ($employee?->position?->name_en) {
            'teacher' => ResumeType::Teacher,
            'mentor' => ResumeType::Mentor,
            default => ResumeType::User,
        };
    }

    public function getStatus(): ?ResumeStatus
    {
        return ResumeStatus::tryFrom($this->status);
    }

    public function getBannerUrl(): ?string
    {
        return $this->bannerUrl;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function getPosition(): ?string
    {
        return $this->position;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getExperiences(): array
    {
        return [];
    }

    public function getLanguages(): array
    {
        return [];
    }

    public function getEducation(): array
    {
        return [];
    }

    public function getSkills(): array
    {
        return [];
    }

    public function getCourses(): array
    {
        return [];
    }

    public function getCertifications(): array
    {
        return [];
    }

    public function getPortfolio(): array
    {
        return [];
    }

    public function getContactInfo(): array
    {
        return [
            'mobile' => $this->mobile,
            'landlineNumber' => $this->landlineNumber,
            'email' => $this->email,
            'address' => $this->address,
        ];
    }

    public function getSocialInfo(): array
    {
        return [
            'whatsapp' => $this->whatsapp,
            'telegram' => $this->telegram,
            'github' => $this->github,
            'dribble' => $this->dribble,
            'gitlab' => $this->gitlab,
            'linkedin' => $this->linkedin,
            'x' => $this->x,
            'instagram' => $this->instagram,
            'website' => $this->website,
        ];
    }
}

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

namespace App\Core\User\DTOs;

use App\Core\User\Entities\User;
use App\Core\User\Enums\ResumeLevel;
use App\Core\User\Enums\ResumeStatus;
use App\Core\User\Enums\ResumeType;

class ResumeDTO
{
    public ?string $bannerUrl = null;

    public ?string $fullName = null;

    public ?string $position = null;

    public ?string $description = null;

    public ?string $shortDescription = null;

    public ?string $whatsapp = null;

    public ?string $telegram = null;

    public ?string $github = null;

    public ?string $dribble = null;

    public ?string $gitlab = null;

    public ?string $linkedin = null;

    public ?string $x = null;

    public ?string $instagram = null;

    public ?string $website = null;

    public ?string $mobile = null;

    public ?string $landlineNumber = null;

    public ?string $email = null;

    public ?string $address = null;

    public ?string $avatarUrl = null;

    public ResumeLevel $level;

    public ?ResumeStatus $status = null;

    public array $experiences = [];

    public array $languages = [];

    public array $education = [];

    public array $skills = [];

    public array $courses = [];

    public array $certifications = [];

    public array $portfolio = [];

    public ?string $uniqueId = null;

    public function __construct(
        public User $user,
        public ResumeType $type
    ) {
        $this->level = ResumeLevel::Junior;
    }

    public function getContactInfo(): array
    {
        return [
            'mobile'         => $this->mobile,
            'landlineNumber' => $this->landlineNumber,
            'email'          => $this->email,
            'address'        => $this->address,
        ];
    }

    public function getSocialInfo(): array
    {
        return [
            'whatsapp'  => $this->whatsapp,
            'telegram'  => $this->telegram,
            'github'    => $this->github,
            'dribble'   => $this->dribble,
            'gitlab'    => $this->gitlab,
            'linkedin'  => $this->linkedin,
            'x'         => $this->x,
            'instagram' => $this->instagram,
            'website'   => $this->website,
        ];
    }
}

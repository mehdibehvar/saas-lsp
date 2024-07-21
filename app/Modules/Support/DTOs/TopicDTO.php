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

namespace App\Modules\Support\DTOs;

use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;

class TopicDTO
{
    public TopicStatus $status;

    public TopicSection $section;

    public bool $isAnonymous = false;

    public ?int $communityId = null;

    public ?BaseModelContract $relatedEntity = null;

    public ?int $department = null;

    public ?string $uniqueId = null;

    public function __construct(
        public User $creator,
        public string $title,
        public string $content
    ) {
        $this->status  = TopicStatus::OPENED;
        $this->section = TopicSection::TICKETING;
    }
}

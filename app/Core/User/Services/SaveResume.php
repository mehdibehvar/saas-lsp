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

namespace App\Core\User\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\User\DTOs\ResumeDTO;
use App\Core\User\Entities\Resume;
use App\Core\User\Mappers\ResumeMapper;
use App\Core\User\Repositories\ResumeRepository;

class SaveResume
{
    public function __construct(
        private ResumeRepository $resumeRepository,
        private MediaService     $mediaService
    ) {
    }

    public function execute(ResumeDTO $data): Resume
    {
        $resume = $this->findResume($data) ?? new Resume();
        $resume = ResumeMapper::entityMap($resume, $data);
        $resume->save();

        if (null !== $data->uniqueId) {
            $this->mediaService->assignToModel(
                new AssignMediaToModelDTO(
                    uniqueId: $data->uniqueId,
                    entityId: $resume->id,
                    entityType: $resume->getMorphClass(),
                )
            );
        }

        return $resume;
    }

    private function findResume(ResumeDTO $data): ?Resume
    {
        return $this->resumeRepository->findByUserID($data->user->id);
    }
}

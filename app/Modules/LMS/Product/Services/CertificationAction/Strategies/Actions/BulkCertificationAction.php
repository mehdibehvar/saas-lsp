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

namespace App\Modules\LMS\Product\Services\CertificationAction\Strategies\Actions;

use App\Modules\LMS\Product\DTOs\CertificationActionDTO;
use App\Modules\LMS\Product\Exceptions\Business\CertificationException;
use App\Modules\LMS\Product\Jobs\CreateCertificationJob;
use App\Modules\LMS\Product\Repositories\CertificationRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class BulkCertificationAction implements ActionInterface
{
    public function __construct(private CertificationRepository $repository)
    {
    }

    public function handle(Collection $records, CertificationActionDTO $dto): void
    {
        $certifications = $this->getCertifications($records, $dto);

        foreach ($records as $record) {
            $cert = $certifications->where('enrollment_id', $record->id)->first();
            if ($cert) {
                continue;
            }
            CreateCertificationJob::dispatch($record, $dto, Auth::user());
        }

        if ($certifications->count() > 0) {
            throw CertificationException::alreadyBulkIssuanceCertification($records->count(), $certifications->count());
        }
    }

    private function getCertifications(Collection $records, CertificationActionDTO $dto): Collection
    {
        return $this->repository
            ->whereIn('enrollment_id', $records->pluck('id')->toArray())
            ->where('type', $dto->type)
            ->where('level', $dto->level)
            ->get(['id', 'enrollment_id']);
    }
}

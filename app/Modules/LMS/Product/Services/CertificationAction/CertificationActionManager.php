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

namespace App\Modules\LMS\Product\Services\CertificationAction;

use App\Modules\LMS\Enrollment\Repositories\EnrollmentRepository;
use App\Modules\LMS\Product\Criterias\EnrollmentCertificationCriteria;
use App\Modules\LMS\Product\Enums\CertificationAction;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\AbstractCertificationActionStrategies;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\BulkCertification;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\SingleCertification;
use App\Modules\LMS\Product\Services\CertificationAction\Strategies\Validations\AbstractValidation;
use Illuminate\Support\Collection;

class CertificationActionManager
{
    private CertificationAction $action;

    private AbstractCertificationActionStrategies $strategy;

    public function __construct(
        string $actionName,
        private EnrollmentRepository $enrollmentRepository,
    ) {
        $this->action   = CertificationAction::fromName($actionName);
        $this->strategy = $this->strategy($this->action);
    }

    public function validate(): AbstractValidation
    {
        return $this->strategy->validation();
    }

    public function count(array $filters): int
    {
        return $this->enrollmentRepository
            ->pushCriteria(resolve(EnrollmentCertificationCriteria::class, [
                'productId'        => $filters['product_id'],
                'progressPercent' => $filters['progress_percent'],
            ]))
            ->count()
        ;
    }

    public function action(array $filters): int
    {
        $dto     = $this->strategy->mapper()->getDTO($filters);
        $records = $this->getRecords($filters);

        if (0 === $records->count()) {
            return 0;
        }

        $this->strategy->action()->handle($records, $dto);

        return $records->count();
    }

    public function getRecords(array $filters): Collection
    {
        return $this->enrollmentRepository
            ->pushCriteria(resolve(EnrollmentCertificationCriteria::class, [
                'productId'        => $filters['product_id']        ?? null,
                'progressPercent' => $filters['progress_percent'] ?? null,
                'enrollmentId'    => $filters['enrollment_id']    ?? null,
            ]))
            ->get()
        ;
    }

    private function strategy(CertificationAction $action): AbstractCertificationActionStrategies
    {
        $class = match ($action) {
            CertificationAction::Single => SingleCertification::class,
            CertificationAction::Bulk   => BulkCertification::class,
        };

        return new $class();
    }
}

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

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\StringUtility;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course as HlmsCourse;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentException;
use App\Modules\LMS\Enrollment\Validators\ImportEnrollmentsValidator;
use App\Modules\LMS\Product\Entities\Product;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;

class ImportEnrollmentService
{
    private Collection $users;

    private Collection $products;

    private Collection $enrollments;

    private Collection $pureEnrollments;

    private \Iterator $records;

    private EnrollmentType $enrollmentType;

    /**
     * @throws UnavailableStream
     * @throws Exception
     */
    public static function make(array $data): self
    {
        if (!isset($data['file']) || !$data['file']->isValid()) {
            throw new \InvalidArgumentException('Invalid file upload.');
        }

        $importEnrollments                  = new self();
        $importEnrollments->records         = $importEnrollments->getFileRecords($data['file']);
        $importEnrollments->pureEnrollments = $importEnrollments->preparePureEnrollments($importEnrollments->records);
        $importEnrollments->enrollmentType  = empty($data['type']) ?
            EnrollmentType::Product :
            EnrollmentType::tryFrom($data['type']);
        $importEnrollments->users       = $importEnrollments->fetchAllUsers();
        $importEnrollments->products    = $importEnrollments->fetchAllProducts();
        $importEnrollments->enrollments = $importEnrollments->getEnrollmentsData();

        return $importEnrollments;
    }

    public function getCreationData(): array
    {
        $creationData = [];
        $enrollments  = $this->enrollments;
        foreach ($enrollments as $enrollment) {
            $creationData[] = [
                'entity' => $enrollment['entity'],
                'user'   => $enrollment['user'],
                'type'   => $this->enrollmentType,
                'price'  => $enrollment['price'],
                'isFree' => false,
                'paidAt' => Carbon::parse($enrollment['paid_at']),
            ];
        }

        return $creationData;
    }

    public function getFileRecords($file): \Iterator
    {
        $csv = Reader::createFromPath($file->getRealPath());
        $csv->setHeaderOffset(0);

        return $csv->getRecords();
    }

    public function getEnrollmentsData(): Collection
    {
        $pureEnrollments = $this->pureEnrollments;
        $enrollments     = [];
        foreach ($pureEnrollments as $enrollment) {
            $enrollment['user'] = $this->getUser($enrollment['email'], $enrollment['mobile'])
                ?? $enrollment['email']
                ?? $enrollment['mobile'];
            $enrollment['entity'] = $this->getEntity((int) $enrollment['course_id']);
            $enrollments[]        = $enrollment;
        }

        return collect($enrollments);
    }

    public function processEnrollments(array $enrollments): array
    {
        $newEnrollments = [];
        $errors         = [];

        foreach ($enrollments as $enr) {
            $this->processSingleEnrollment($enr, $newEnrollments, $errors);
        }

        if (\count($errors)) {
            throw new ValidateException($errors);
        }

        return $newEnrollments;
    }

    private function preparePureEnrollments(array|\Iterator $records): Collection
    {
        ImportEnrollmentsValidator::validateOrFail(collect($records)->toArray());

        return collect($records)->map(function ($record) {
            return [
                'mobile'    => empty($record['mobile']) ? null : $this->transformMobile($record['mobile']),
                'email'     => empty($record['email']) ? null : $record['email'],
                'course_id' => empty($record['course_id']) ? null : $record['course_id'],
                'price'     => empty($record['price']) ? 0 : $this->normalizePrice($record['price']),
                'paid_at'   => empty($record['paid_at']) ? null : $this->parsePaidAt($record['paid_at']),
            ];
        });
    }

    private function transformMobile(?string $mobile): ?string
    {
        return empty($mobile) ? null : StringUtility::transformMobile($mobile);
    }

    private function normalizePrice($price): string
    {
        return empty($price) ? '0' : number_to_en($price);
    }

    private function parsePaidAt(?string $paidAt): ?Carbon
    {
        return empty($paidAt) ? null : Carbon::parse(DateTime::jalaliToGregorian($paidAt));
    }

    private function getUser(?string $email, ?string $mobile)
    {
        return $this->users->where('mobile', $mobile)->first() ?? $this->users->where('email', $email)->first() ?? null;
    }

    private function getEntity(int $courseId)
    {
        return $this->products->where('id', $courseId)->first() ?? null;
    }

    private function fetchAllUsers(): Collection
    {
        $emails  = $this->pureEnrollments->pluck('email')->toArray();
        $mobiles = $this->pureEnrollments->pluck('mobile')->toArray();

        return User::whereIn('email', $emails)->orWhereIn('mobile', $mobiles)->get();
    }

    private function fetchAllProducts(): Collection
    {
        $courseIds = $this->pureEnrollments->pluck('course_id')->toArray();
        if (EnrollmentType::Product === $this->enrollmentType) {
            $products = Product::findMany($courseIds);
        }
        if (EnrollmentType::HlmsCourse === $this->enrollmentType) {
            $products = HlmsCourse::findMany($courseIds);
        }

        return $products ?? collect([]);
    }

    private function processSingleEnrollment(array $enr, array &$newEnrollments, array &$errors): void
    {
        try {
            if (!$this->isValidUser($enr['user'])) {
                $errors[] = sprintf('کاربر %s پیدا نشد.', $enr['user']);

                return;
            }

            $newEnrollments[] = $this->createEnrollment($enr);
        } catch (EnrollmentException $e) {
            $errors[] = sprintf(
                'کاربر %s پیش از این در دوره %s ثبت نام شده است.',
                $enr['user']->real_name,
                $enr['entity']->title ?? $enr['entity']->name_fa
            );
        }
    }

    private function isValidUser($user): bool
    {
        return $user instanceof User;
    }

    private function createEnrollment(array $enrollmentData): Enrollment
    {
        return (new EnrollmentService($enrollmentData['entity'], $enrollmentData['user'], $enrollmentData['type']))
            ->setPayAmount((int) $enrollmentData['price'])
            ->setForceFree($enrollmentData['isFree'])
            ->setPaidAt($enrollmentData['paidAt'])
            ->save()
        ;
    }
}

<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Enrollment\Services\ImportEnrollmentService;
use App\Modules\LMS\Enrollment\Validators\ImportCsvEnrollmentValidator;
use Illuminate\Http\Request;

class ImportEnrollmentController extends Controller
{
    public function importFrom()
    {
        return WebResponse::view('modules.lms.enrollment.import-form');
    }

    public function import(Request $request)
    {
        ImportCsvEnrollmentValidator::validateOrFail($request->all());
        $enrollmentService = ImportEnrollmentService::make($request->all());
        $enrollments = $enrollmentService->getCreationData();

        $newEnrollments = $this->processEnrollments($enrollments);

        return $this->handleImportResult($newEnrollments);
    }

    private function processEnrollments(array $enrollments): array
    {
        $newEnrollments = [];
        $errors = [];

        foreach ($enrollments as $enr) {
            $this->processSingleEnrollment($enr, $newEnrollments, $errors);
        }

        if (count($errors)) {
            throw new ValidateException($errors);
        }

        return $newEnrollments;
    }

    private function processSingleEnrollment(array $enr, array &$newEnrollments, array &$errors): void
    {
        try {
            if (! $this->isValidUser($enr['user'])) {
                $errors[] = sprintf('کاربر %s پیدا نشد.', $enr['user']);

                return;
            }

            $newEnrollments[] = $this->createEnrollment($enr);
        } catch (EnrollmentApplicationException $e) {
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

    private function createEnrollment(array $enrollmentData)
    {
        return (new EnrollmentService($enrollmentData['entity'], $enrollmentData['user'], $enrollmentData['type']))
            ->setPayAmount((int) $enrollmentData['price'])
            ->setForceFree($enrollmentData['isFree'])
            ->setPaidAt($enrollmentData['paidAt'])
            ->save();
    }

    private function handleImportResult(array $newEnrollments)
    {
        return redirect()
            ->route('lms.enrollment.import')
            ->with(
                'message',
                sprintf('%s دانشجو با موفقیت در صف ایمپورت قرار گرفت و به زودی ایمپورت میشوند.', count($newEnrollments))
            );
    }
}

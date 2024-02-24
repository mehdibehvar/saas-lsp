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

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Enrollment\Services\ImportEnrollmentService;
use App\Modules\LMS\Enrollment\Validators\ImportEnrollmentsValidator;
use Illuminate\Http\Request;
use League\Csv\Exception;
use League\Csv\UnavailableStream;

class ImportEnrollmentController extends Controller
{
    public function importFrom()
    {
        return WebResponse::view('modules.lms.enrollment.import-form');
    }

    /**
     * @throws UnavailableStream
     * @throws Exception
     * @throws ValidateException
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt',
        ]);
        $enrollmentService = ImportEnrollmentService::make($request->all());
        ImportEnrollmentsValidator::validateOrFail([
            'enrollments' => $enrollmentService->getEnrollmentsData(),
        ]);
        $enrollments    = $enrollmentService->getCreationData();
        $newEnrollments = [];
        $errors         = [];
        foreach ($enrollments as $enr) {
            try {
                if (! $enr['user'] instanceof User) {
                    $errors[] = sprintf('کاربر %s پیدا نشد.', $enr['user']);
                    continue;
                }
                $newEnrollments[] = (new EnrollmentService($enr['entity'], $enr['user'], $enr['type']))
                    ->setPayAmount((int) $enr['price'])
                    ->setForceFree($enr['isFree'])
                    ->setPaidAt($enr['paidAt'])
                    ->save()
                ;
            } catch (EnrollmentApplicationException $e) {
                $errors[] = sprintf('کاربر %s پیش از این در دوره %s ثبت نام شده است.', $enr['user']->real_name, $enr['entity']->title ?? $enr['entity']->name_fa);
            }
        }
        if (isset($errors)) {
            throw new ValidateException($errors);
        }

        return WebResponse::view('modules.lms.enrollment.import-form', [
            'newEnrollments' => $newEnrollments,
        ]);
    }
}

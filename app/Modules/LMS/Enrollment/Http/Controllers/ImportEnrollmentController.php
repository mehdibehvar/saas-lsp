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
use App\Http\Controllers\Controller;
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

        try {
            $enrollmentService = ImportEnrollmentService::make($request->all());
            $enrollments       = $enrollmentService->getCreationData();

            $newEnrollments = $enrollmentService->processEnrollments($enrollments);

            return redirect()
                ->route('lms.enrollment.import')
                ->with(
                    'message',
                    sprintf('%s دانشجو با موفقیت در صف ایمپورت قرار گرفت و به زودی ایمپورت میشوند.',
                        \count($newEnrollments))
                )
            ;
        } catch (ValidateException $e) {
            return redirect()
                ->back()
                ->withErrors($e->getErrors())
                ->withInput()
            ;
        }
    }
}

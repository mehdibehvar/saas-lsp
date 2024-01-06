<?php

declare(strict_types=1);

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Enrollment\Services\ImportEnrollmentService;
use App\Modules\LMS\Enrollment\Validators\ImportEnrollmentsValidator;
use Illuminate\Http\Request;
use League\Csv\Exception;
use League\Csv\UnavailableStream;

class EnrollmentDataExchangeController
{
    /**
     * @throws UnavailableStream
     * @throws Exception
     * @throws ValidateException
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv',
        ]);
        $enrollmentService = ImportEnrollmentService::make($request->all());
        ImportEnrollmentsValidator::validateOrFail([
            'enrollments' => $enrollmentService->getEnrollmentsData(),
        ]);
        $enrollments = $enrollmentService->getCreationData();
        $newEnrollments = [];
        $errors = [];
        foreach ($enrollments as $enr) {
            try {
                $newEnrollments[] = (new EnrollmentService($enr['entity'], $enr['user'], $enr['type']))
                    ->setPayAmount((int) $enr['price'])
                    ->setForceFree($enr['isFree'])
                    ->setPaidAt($enr['paidAt'])
                    ->setCreatedBy($enr['createdBy'] ?? null)
                    ->save();
            } catch (EnrollmentApplicationException $e) {
                $errors[] = sprintf(
                    'کاربر %s پیش از این در دوره %s ثبت نام شده است.',
                    $enr['user']->real_name,
                    $enr['entity']->title ?? $enr['entity']->name_fa
                );
            }
        }

        if (! empty($errors)) {
            throw new ValidateException($errors);
        }

        return WebResponse::view(
            'modules.lms.enrollment.import-form',
            [
                'newEnrollments' => $newEnrollments,
            ]
        );
    }
}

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

use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Excels\EnrollmentDownloadExcel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ExportEnrollmentController extends Controller
{
    public function export(Request $request)
    {
        return Excel::download(
            new EnrollmentDownloadExcel($request),
            sprintf('%s.%s', EnrollmentDownloadExcel::fileName($request), 'xlsx'),
            'Xlsx',
        );
    }
}

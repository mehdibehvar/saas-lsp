<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;

class TeacherController
{
    public function stats()
    {
        $teacherPosition = Position::find(9);
        $teachersCount = Employee::where('position_id', $teacherPosition?->id)?->count() ?? 0;

        return JsonResponse::success('', [
            'teachers_count' => $teachersCount,
        ]);
    }
}

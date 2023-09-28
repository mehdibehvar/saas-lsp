<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\LMS\Faculty\Services\FacultyRichCollector;
use Illuminate\Http\Request;

class FacultyStatsController
{
    private FacultyRichCollector $facultyRichCollector;

    public function __construct()
    {
        $this->facultyRichCollector = new FacultyRichCollector();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->facultyRichCollector->fromRequest($request)->result());
    }


    public function mentorsStats()
    {
        //TODO: Who is mentor?
        $mentorPosition = Position::find(11);
        $mentorsCount = Employee::where('position_id', $mentorPosition?->id)?->count() ?? 0;

        return JsonResponse::success('', [
            'mentors_count' => $mentorsCount,
        ]);
    }


    public function teachersStats()
    {
        $teacherPosition = Position::find(9);
        $teachersCount = Employee::where('position_id', $teacherPosition?->id)?->count() ?? 0;

        return JsonResponse::success('', [
            'teachers_count' => $teachersCount,
        ]);
    }
}

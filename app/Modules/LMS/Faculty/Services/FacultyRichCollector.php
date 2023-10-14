<?php

namespace App\Modules\LMS\Faculty\Services;

use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Http\Request;

class FacultyRichCollector extends RichCollector
{
    public function teachersStats(Request $request): void
    {
        $teacherPosition = Position::find(9);
        $teachersCount = Employee::where('position_id', $teacherPosition?->id)?->count() ?? 0;

        $this->data['teachers_count'] = $teachersCount;
    }

    public function mentorsStats(Request $request): void
    {
        //TODO: Who is mentor?
        $mentorPosition = Position::find(11);
        $mentorsCount = Employee::where('position_id', $mentorPosition?->id)?->count() ?? 0;

        $this->data['mentors_count'] = $mentorsCount;
    }

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return null;
    }
}

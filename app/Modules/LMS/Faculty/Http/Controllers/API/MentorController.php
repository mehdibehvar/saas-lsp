<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;

class MentorController
{
    public function stats()
    {
        //TODO: Who is mentor?
        $mentorPosition = Position::find(11);
        $mentorsCount = Employee::where('position_id', $mentorPosition?->id)?->count() ?? 0;

        return JsonResponse::success('', [
            'mentors_count' => $mentorsCount,
        ]);
    }
}

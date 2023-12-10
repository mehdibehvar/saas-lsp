<?php

namespace App\Modules\LMS\Faculty\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Faculty\Http\Filters\TeachersFilter;
use App\Modules\LMS\Faculty\Validators\UpdateTeacherValidator;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachersFilter = new TeachersFilter();
        $teachers = $teachersFilter
            ->search($request->get('s'))
            ->orderByDesc('lms_faculty.id')
            ->paginate(100);

        return WebResponse::view('modules.lms.teacher.list', compact('teachers'));
    }

    public function update(Request $request, User $user)
    {
        $updateTeacherValidator = UpdateTeacherValidator::validateOrFail($request->all());

        $user->update([
            'real_name' => $updateTeacherValidator->get('real_name'),
            'slug' => $updateTeacherValidator->get('slug'),
        ]);

        return JsonResponse::success('بروزرسانی شد.');
    }
}

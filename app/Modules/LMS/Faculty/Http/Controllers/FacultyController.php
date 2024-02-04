<?php

namespace App\Modules\LMS\Faculty\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Faculty\Http\Filters\FacultyFilter;
use App\Modules\LMS\Faculty\Validators\UpdateTeacherValidator;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index(Request $request, string $type)
    {
        $faculty = (new FacultyFilter())
            ->as(FacultyType::tryFromName($type))
            ->search($request->get('s'))
            ->paginate(100);

        return WebResponse::view("modules.lms.faculty.list", compact('faculty'));
    }

    public function update(Request $request, int $id)
    {
        $updateTeacherValidator = UpdateTeacherValidator::validateOrFail($request->all());

        User::query()->where('id', $id)->update([
            'real_name' => $updateTeacherValidator->get('real_name'),
            'slug' => $updateTeacherValidator->get('slug'),
        ]);

        return JsonResponse::success('بروزرسانی شد.');
    }
}

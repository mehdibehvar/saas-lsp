<?php

namespace App\Core\User\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\Resume;
use App\Core\User\Entities\User;
use App\Core\User\Enums\ResumeType;
use App\Core\User\Services\UserResumeService;
use App\Core\User\Validators\SaveResumeValidator;
use App\Modules\HR\Shared\Enums\Positions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeController
{
    public function form(Request $request, User $user)
    {
        $resume = Resume::findByUserId($user->id);

        return WebResponse::view('modules.core.user.resume.form-add-edit', compact('user', 'resume'));
    }

    public function save(Request $request, User $user)
    {
        $resumeValidator = SaveResumeValidator::validateOrFail($request->all());

        $resume = $resumeValidator->asDTO();

        $userResumeService = new UserResumeService($user, $resume);
        $userResumeService->save();

        return JsonResponse::success('ذخیره شد');
    }
}

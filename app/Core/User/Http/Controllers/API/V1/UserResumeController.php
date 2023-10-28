<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\FacultyMemberResourceCollection;
use App\Modules\LMS\Faculty\Enums\Type;
use Illuminate\Http\Request;

class UserResumeController
{
    public function resume(Request $request, $keyword)
    {
        $user = UserService::findBySlug($keyword, ['resume']);
        if(!$user){
            return JsonResponse::notFound('کاربر پیدا نشد');
        }
        $resume = $user->resume;
        $userAsFacultyMember = $user->faculty;
        if (!$userAsFacultyMember) {
            return JsonResponse::success('', (new FacultyMemberResourceCollection($userAsFacultyMember, $user, $resume))->toArray($request));
        }

        if ($userAsFacultyMember->type == Type::Teacher) {
            $products = $userAsFacultyMember->mainTeacherOfProducts(['publishedDemoItems.attachments', 'community']);
        } else {
            $products = $userAsFacultyMember->products(['publishedDemoItems', 'community']);
        }
        return JsonResponse::success('', (new FacultyMemberResourceCollection($userAsFacultyMember, $user, $resume, $products))->toArray($request));
    }
}

<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Enums\Type;
use App\Modules\LMS\Faculty\Http\Resources\FacultyMemberResourceCollection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class FacultyController
{
    public function facultyMemberProducts(Request $request, User $user)
    {
        $userAsFacultyMember = $user->faculty;

        if (!$userAsFacultyMember) {
            return JsonResponse::notFound('کاربر پیدا نشد');
        }

        if($userAsFacultyMember->type == Type::Teacher){
            $products = $userAsFacultyMember->mainTeacherOfProducts(['publishedDemoItems', 'publishedDemoItems.attachments','community']);
        }else{
            $products = $userAsFacultyMember->products(['publishedDemoItems', 'community']);
        }
        $resume = $user->resume;
        return JsonResponse::success('', (new FacultyMemberResourceCollection($userAsFacultyMember, $products, $resume))->toArray($request));
    }
}

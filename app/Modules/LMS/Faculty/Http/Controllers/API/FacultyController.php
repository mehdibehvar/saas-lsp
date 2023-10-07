<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Http\Resources\FacultyMemberResourceCollection;
use Illuminate\Http\Request;

class FacultyController
{
    public function facultyMemberProducts(Request $request, User $user)
    {
        $userAsFacultyMember = $user->faculty;

        if(!$userAsFacultyMember){
            return JsonResponse::notFound('کاربر پیدا نشد');
        }

        $products = $userAsFacultyMember->products(['publishedDemoItems']);
        $resume = $user->resume;
        return new FacultyMemberResourceCollection($userAsFacultyMember, $products, $resume);
    }
}

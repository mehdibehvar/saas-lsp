<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Http\Resources\FacultyMemberResourceCollection;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Request;

class UserResumeController
{
    public function resume(Request $request, User $user)
    {
        $resume = $user->resume;
        $products = $user->productFaculty()
            ->wherePivot('type', FacultyType::Teacher)
            ->wherePivot('is_main', true)
            ->where('is_on_sale', true)
            ->with(['publishedDemoItems', 'community'])
            ->withCount([
                'items as published_items_count_without_chapters_and_headings' => function ($query) {
                    $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                        ->whereNotNull('published_at');
                }
            ])
            ->get();

        if ($products->isEmpty()) {
            return JsonResponse::success('', (new FacultyMemberResourceCollection($user, $resume))->toArray($request));
        }

        return JsonResponse::success('', (new FacultyMemberResourceCollection($user, $resume, $products))->toArray($request));
    }
}

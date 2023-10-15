<?php

namespace App\Core\User\Services;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\Support\Entities\Topic;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserRichCollector extends RichCollector
{
    public function courses(Request $request, array $data): void
    {
        $enrollments = Enrollment::query()
            ->where('user_id', UserService::userId())
            ->whereNull('refunded_at')
            ->paginate($data['per_page'] ?? config('pagination.default_per_page'));

        $enrollments->where('entity_type', '=', 'lms_products')
            ->load([
                'entity' => function ($query) {
                    $query->withCount([
                        'items as published_items_count_without_chapters_and_headings' => function ($query) {
                            $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                                ->whereNotNull('published_at');
                        }
                    ]);
                },
                'entity.publishedItems'
            ]);

        UserEnrollmentsResource::collection($enrollments);

        $this->data['enrollments'] = $enrollments->toArray();
    }

    public function stats(Request $request): void
    {
        $stats = [
            'courses_count' => Enrollment::where('user_id', UserService::userId())->count(),
            'questions_count' => Topic::where('creator_id', UserService::userId())->count(),
            'comments_count' => Comment::where('author_id', UserService::userId())->count(),
            'days_with_7learn' => Carbon::parse(UserService::user()->created_at)->diffInDays(Carbon::now()),
        ];

        $this->data['stats'] = $stats;
    }

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        // TODO: Implement getDtoOfMethod() method.
    }
}
